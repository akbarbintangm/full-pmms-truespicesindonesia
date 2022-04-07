@extends('layouts.app')

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-content')
@endsection
@section('dashboard-menu')
@endsection
@section('dashboard-menu-item')
@endsection

@section('label-menu-content')
@endsection
@section('label-menu')
@endsection
@section('label-menu-item')
@endsection

@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-summary-menu-item')
@endsection
@section('bahan-baku-reputasi-menu-item')
@endsection

@section('produksi-menu-content')
    menu-active
@endsection
@section('produksi-menu')
    active
@endsection
@section('produksi-menu-item')
    active current-page
@endsection
@section('produksi-transfer-menu-item')
@endsection
@section('produksi-harian-menu-item')
    has-sub active current-page
@endsection
@section('produksi-harian-data-menu-item')
    active current-page
@endsection
@section('produksi-harian-buruh-menu-item')
@endsection
@section('produksi-wip-menu-item')
@endsection

@section('content')
    {{-- sidebar @s --}}
    @include('layouts.sidebar')
    {{-- sidebar @e --}}
    {{-- main @s --}}
    <div class="nk-main">
        {{-- wrap @s --}}
        <div class="nk-wrap">
            {{-- main header @s --}}
            @include('layouts.header')
            {{-- main header @e --}}
            {{-- content @s --}}
            <div class="nk-content ">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('harian-produksi') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Produksi
                                        </h3>
                                    </div>{{-- .nk-block-head-content --}}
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
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-reports"></em><span>Tambah Item</span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <!-- With Footer Header -->
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>X.NMSATFRD0084
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">CL - Cloves</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>Alfin
                                                                    Sugestian</p>
                                                                <a href="#" class="btn btn-info">
                                                                    <p>Shift 1 ( {{ date('g:i A') }} &mdash;
                                                                        {{ date('g:i A') }} )</p>
                                                                </a>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total : 170 Karung</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>Enrico Reky
                                                                </p>
                                                                <li>
                                                                    <div class="drodown">
                                                                        <a href="#"
                                                                            class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                            data-toggle="dropdown"><em
                                                                                class="icon ni ni-users mr-3"></em><span><span
                                                                                    class="d-none d-md-inline">Line
                                                                                    A</span></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <ul class="link-list-opt no-bdr">
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Brandon <span
                                                                                                class="ml-3 badge badge-outline-success">Team
                                                                                                Lead</span></p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Charlie <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Sukajan <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Dadang <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Dany <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>

                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-6">

                                                                <p class="card-text"><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y - g:i A') }}
                                                                </p>


                                                            </div>
                                                            <div class="col-xl-6 text-right">


                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                            <th>Kode Bag</th>
                                                            <th>Berat (Kg)</th>
                                                            <th>Susut (Kg)</th>
                                                            <th>Waktu</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>X.NMSATFRD0085</td>
                                                            <td>20 Kg</td>
                                                            <td>0.10 Kg</td>
                                                            <td><em class="icon ni ni-calendar mr-2"></em>09.00 AM &mdash;
                                                                <em class="icon ni ni-calendar mr-2"></em>03.00 PM
                                                            </td>
                                                            <td>
                                                                Elfath <br>
                                                                <em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                            </td>
                                                            <td>
                                                                <li>
                                                                    <div class="drodown">
                                                                        <a href="#"
                                                                            class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                            data-toggle="dropdown"><em
                                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <ul class="link-list-opt no-bdr">
                                                                                <li>
                                                                                    <a href="" data-toggle="modal"
                                                                                        data-target="#next-step2"
                                                                                        class="justify">
                                                                                        <span><em
                                                                                                class="icon ni ni-swap-alt-fill mr-2"></em>Lanjut
                                                                                            Step 2
                                                                                        </span></a>
                                                                                    </button>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="" data-toggle="modal"
                                                                                        data-target="#edit-modal"
                                                                                        class="justify">
                                                                                        <span><em
                                                                                                class="icon ni ni-pen-alt-fill mr-2"></em>Edit
                                                                                            & Details</span>
                                                                                        </button></a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <span><em
                                                                                                class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                        {{-- </div> --}}
                                        <!-- nk-block -->
                                    </div>

                                </div>{{-- .row --}}
                            </div>{{-- .nk-block --}}
                        </div>
                    </div>
                </div>
            </div>
            {{-- content @e --}}
            {{-- footer @s --}}
            @include('layouts.footer')

            {{-- footer @e --}}
        </div>
        {{-- wrap @s --}}
    </div>
    {{-- main @e --}}

    {{-- Add Modal --}}
    <div class="modal fade" tabindex="-1" id="modal-add">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Item</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">

                    <form action="#" class="form-validate is-alter">
                        {{-- Input Bahan Baku --}}
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Input Bahan Baku</h6>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">Bahan Baku</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select form-control form-control-lg selectpicker"
                                                    data-search="on">
                                                    <option value="" disabled>- Pilih Bahan Baku -</option>
                                                    <option value="x">CL - Cloves</option>
                                                    <option value="y">CLS - Cloves Stems</option>
                                                    <option value="z">CLHPS - Cloves HPS</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Jam Masuk</label>
                                            <input type="time" class="form-control" id="pay-amount"
                                                placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat Bahan Baku (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Step 1 --}}
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Proses Step 1</h6>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <h6>Hasil Proses 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Reject 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Susut</h6>
                                <hr>

                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label">Jam Selesai</label>
                                    <input type="time" class="form-control" id="pay-amount"
                                        placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
                                </div>

                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>

                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="edit-modal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Item</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">

                    <form action="#" class="form-validate is-alter">
                        {{-- Input Bahan Baku --}}
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Input Bahan Baku</h6>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">Bahan Baku</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select form-control form-control-lg selectpicker"
                                                    data-search="on">
                                                    <option value="" disabled>- Pilih Bahan Baku -</option>
                                                    <option value="x">CL - Cloves</option>
                                                    <option value="y">CLS - Cloves Stems</option>
                                                    <option value="z">CLHPS - Cloves HPS</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Jam Masuk</label>
                                            <input type="time" class="form-control" id="pay-amount"
                                                placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat Bahan Baku (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Step 1 --}}
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Proses Step 1</h6>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <h6>Hasil Proses 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Reject 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Susut</h6>
                                <hr>

                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label">Jam Selesai</label>
                                    <input type="time" class="form-control" id="pay-amount"
                                        placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
                                </div>

                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>

                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Next Step 2 Modal --}}
    <div class="modal fade" tabindex="-1" id="next-step2">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Item</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">

                    <form action="#" class="form-validate is-alter">
                        {{-- Input Bahan Baku --}}
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Input Bahan Baku</h6>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">Bahan Baku</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select form-control form-control-lg selectpicker"
                                                    data-search="on">
                                                    <option value="" disabled>- Pilih Bahan Baku -</option>
                                                    <option value="x">CL - Cloves</option>
                                                    <option value="y">CLS - Cloves Stems</option>
                                                    <option value="z">CLHPS - Cloves HPS</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Jam Masuk</label>
                                            <input type="time" class="form-control" id="pay-amount"
                                                placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat Bahan Baku (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Step 1 --}}
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Proses Step 1</h6>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <h6>Hasil Proses 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Reject 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Susut</h6>
                                <hr>

                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label">Jam Selesai</label>
                                    <input type="time" class="form-control" id="pay-amount"
                                        placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
                                </div>

                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>

                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
