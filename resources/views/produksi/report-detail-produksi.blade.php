@extends('layouts.app')

@section('title-page')
    Detail Report Harian Produksi
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-item')
@endsection
@section('dashboard-menu-content')
@endsection
@section('dashboard-menu')
@endsection
@section('dashboard-primary-menu-item')
@endsection

@section('label-menu-item')
@endsection
@section('label-menu-content')
@endsection
@section('label-menu')
@endsection
@section('label-baku-menu-item')
@endsection

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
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
@section('produksi-harian-data-menu-item')
@endsection
@section('produksi-harian-report-menu-item')
    active current-page
@endsection
@section('produksi-wip-menu-item')
@endsection

@section('users-menu-item')
@endsection
@section('user-menu-content')
@endsection
@section('user-menu')
@endsection
@section('user-karyawan-menu-item')
@endsection
@section('user-supplier-menu-item')
@endsection

@section('menu-akses-menu-item')
@endsection
@section('menu-akses-content')
@endsection
@section('menu-akses')
@endsection
@section('menu-akses-primary-menu-item')
@endsection

@section('meta-link')
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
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
                                            <a href="{{ route('report-harian-produksi') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Laporan Harian Produksi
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
                                                    {{-- <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary"><em class="icon ni ni-plus-c"></em><span>Tambah Item</span>
                                                        </button>
                                                    </li> --}}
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
                                                        <em class="icon ni ni-scan mr-2"></em>0001
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title"><em
                                                                        class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                            class="d-none d-md-inline">{{ date('l, d F Y') }}</span>
                                                                </h5>

                                                                <a href="#" class="btn btn-info">
                                                                    <p>Shift 1 ( {{ date('g:i A') }} &mdash;
                                                                        {{ date('g:i A') }} )</p>
                                                                </a>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Berat : 170 Kg</h5>

                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>FRD - Ferdy
                                                                </p>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">

                                                    </div>
                                                </div>


                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">

                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab"
                                                            href="#tabItem1">All</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#tabItem2">Sisa
                                                            Bahan</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#tabItem3">Sisa
                                                            Hasil</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab"
                                                            href="#tabItem4">Reject</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tabItem1">

                                                        <table class="datatable-init table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Bahan Baku</th>
                                                                    <th>Supplier</th>
                                                                    <th>Line</th>
                                                                    <th>Team Leader</th>
                                                                    <th>Shift</th>
                                                                    <th>Supervisor</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>X.CL.FRD.0001</td>
                                                                    <td>CL - Cloves</td>
                                                                    <td>FRD - Ferdy</td>
                                                                    <td>A</td>
                                                                    <td>Brandon</td>
                                                                    <td><span
                                                                            class="badge badge-md bg-info text-white border-white round-lg">Shift
                                                                            1</span></td>
                                                                    <td>Karjo</td>
                                                                    <td>
                                                                        Elfath <br>
                                                                        <em
                                                                            class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                                class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                                    </td>
                                                                    <td><a href="{{ route('detail-line') }}"
                                                                            class="btn btn-primary">Detail</a></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane" id="tabItem2">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <div class="form-control-wrap">
                                                                    <div class="form-control-select">
                                                                        <select class="form-control" data-search="on">
                                                                            <option value="" disabled>-
                                                                                Pilih Item -</option>
                                                                            <option value="x">CL - Cloves</option>
                                                                            <option value="x">NMAB - Nutmeg ABCD</option>
                                                                            <option value="x">MCF - Mace Whole FAQ</option>
                                                                            <option value="y">CHI - Chilli</option>
                                                                            <option value="z">KYT - Kunyit</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-6">
                                                                <div class="text-right">
                                                                    <button type="button" data-toggle="modal"
                                                                        data-target="#print-label-bahan"
                                                                        class="btn btn-primary mb-3 text-right"><em
                                                                            class="icon ni ni-printer-fill"></em><span>Cetak
                                                                            Label</span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <table class="datatable-init table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Line</th>
                                                                    <th>Berat (Kg)</th>
                                                                    <th>Rincian</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>A</td>
                                                                    <td>5.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>B</td>
                                                                    <td>15.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>C</td>
                                                                    <td>35.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>D</td>
                                                                    <td>45.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>E</td>
                                                                    <td>25.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>F</td>
                                                                    <td>85.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>

                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <th>GRAND TOTAL</th>
                                                                    <th>100.0 Kg</th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane" id="tabItem3">
                                                        <div class="row mb-3">
                                                            <div class="col-xl-6">
                                                                <div class="form-control-wrap">
                                                                    <div class="form-control-select">
                                                                        <select class="form-control" data-search="on">
                                                                            <option value="" disabled>-
                                                                                Pilih Item -</option>
                                                                            <option value="x">CL - Cloves</option>
                                                                            <option value="x">NMAB - Nutmeg ABCD</option>
                                                                            <option value="x">MCF - Mace Whole FAQ</option>
                                                                            <option value="y">CHI - Chilli</option>
                                                                            <option value="z">KYT - Kunyit</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-6">

                                                            </div>
                                                        </div>

                                                        <table class="datatable-init table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Line</th>
                                                                    <th>Berat (Kg)</th>
                                                                    <th>Rincian</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>A</td>
                                                                    <td>5.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>B</td>
                                                                    <td>15.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>C</td>
                                                                    <td>35.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>D</td>
                                                                    <td>45.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>E</td>
                                                                    <td>25.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>F</td>
                                                                    <td>85.0 Kg</td>
                                                                    <td><button type="button" class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>

                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <th>GRAND TOTAL</th>
                                                                    <th>100.0 Kg</th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane" id="tabItem4">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <div class="form-control-wrap">
                                                                    <div class="form-control-select">
                                                                        <select class="form-control" data-search="on">
                                                                            <option value="" disabled>-
                                                                                Pilih Item -</option>
                                                                            <option value="x">CL - Cloves</option>
                                                                            <option value="x">NMAB - Nutmeg ABCD</option>
                                                                            <option value="x">MCF - Mace Whole FAQ</option>
                                                                            <option value="y">CHI - Chilli</option>
                                                                            <option value="z">KYT - Kunyit</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-6">
                                                                <div class="text-right">
                                                                    <button type="button" data-toggle="modal"
                                                                        data-target="#print-label-reject"
                                                                        class="btn btn-primary mb-3 text-right"><em
                                                                            class="icon ni ni-printer-fill"></em><span>Cetak
                                                                            Label</span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <table class="datatable-init table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Line</th>
                                                                    <th>Berat (Kg)</th>
                                                                    <th>Rincian</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>A</td>
                                                                    <td>5.0 Kg</td>
                                                                    <td><button type="button"
                                                                            class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>B</td>
                                                                    <td>15.0 Kg</td>
                                                                    <td><button type="button"
                                                                            class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>C</td>
                                                                    <td>35.0 Kg</td>
                                                                    <td><button type="button"
                                                                            class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>D</td>
                                                                    <td>45.0 Kg</td>
                                                                    <td><button type="button"
                                                                            class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>E</td>
                                                                    <td>25.0 Kg</td>
                                                                    <td><button type="button"
                                                                            class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>F</td>
                                                                    <td>85.0 Kg</td>
                                                                    <td><button type="button"
                                                                            class="btn btn-sm btn-primary"
                                                                            data-toggle="modal"
                                                                            data-target="#rincian">Detail Item</button></td>
                                                                </tr>

                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <th>GRAND TOTAL</th>
                                                                    <th>100.0 Kg</th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>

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
    <div class="modal fade" tabindex="-1" id="rincian">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Item</h5><br>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <h6 class="text-primary mb-2"><em class="icon ni ni-sort-line mr-2"></em> Line A</h6>
                    <div class="card card-preview">
                        <div class="card-inner">
                            <table class="table table-borderless w-100">
                                <thead>
                                    <tr>
                                        <th>Step</th>
                                        <th>Item</th>
                                        <th>Berat (Kg)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Step - 1</td>
                                        <td>CL - Cloves</td>
                                        <td>5.0 Kg</td>
                                    </tr>
                                    <tr>
                                        <td>Step - 2</td>
                                        <td>NMAB - Nutmeg</td>
                                        <td>15.0 Kg</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>SUB TOTAL</th>
                                        <th></th>
                                        <th>20.0 Kg</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
    {{-- Next Step 1 Modal --}}
    <div class="modal fade" tabindex="-1" id="print-label-bahan">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cetak Label Sisa Bahan</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. Urut Sak</label>
                            <div class="form-control-wrap">
                                <div class="form-control-select">
                                    <select class="form-control" data-search="on" id="sakSelect">
                                        <option value="default_option" disabled>- Pilih No. Urut Sak -</option>
                                        <option value="0001">0001</option>
                                        <option value="0002">0002</option>
                                        <option value="0003">0003</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                    title="001 sebagai awal untuk penomoran PO"></em></span></label>
                        <div class="card card-preview">
                            <div class="card-inner text-center">
                                <h4><span class="h4">RP</span>.<span class="h4"
                                        id="valBB">CL</span>.<span class="h4" id="valSup">FRD</span>.<span
                                        class="h4">001</span>/<span class="h4"
                                        id="valUrutSak">001</span>/<span class="h4">{{ date('dmy') }}</span>
                                </h4>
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

    <div class="modal fade" tabindex="-1" id="print-label-reject">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cetak Label Bahan Reject</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. Urut Sak</label>
                            <div class="form-control-wrap">
                                <div class="form-control-select">
                                    <select class="form-control" data-search="on" id="sakSelect2">
                                        <option value="default_option" disabled>- Pilih No. Urut Sak -</option>
                                        <option value="0001">0001</option>
                                        <option value="0002">0002</option>
                                        <option value="0003">0003</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                    title="001 sebagai awal untuk penomoran PO"></em></span></label>
                        <div class="card card-preview">
                            <div class="card-inner text-center">
                                <h4><span class="h4">Z</span>.<span class="h4"
                                        id="valBB">CL</span>.<span class="h4" id="valSup">FRD</span>.<span
                                        class="h4">001</span>/<span class="h4"
                                        id="valUrutSak2">001</span>/<span class="h4">{{ date('dmy') }}</span>
                                </h4>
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
    {{-- <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script> --}}
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript">
    $(document).ready(function () {
        $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        $(document).ready(function() {
            $('#sakSelect').change(function() {
                $('#valUrutSak').html($(this).val());
            }).change();
        });
        $(document).ready(function() {
            $('#sakSelect2').change(function() {
                $('#valUrutSak2').html($(this).val());
            }).change();
        });
    });
    <script>
@endsection
