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
                                        <h3 class="nk-block-title page-title">Transfer Produksi</h3>
                                        <div class="nk-block-des text-soft">
                                            {{-- <p>Welcome to TruSpices</p> --}}
                                        </div>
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
                                                            {{-- <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li><a href="#"><span>Last 30 Days</span></a></li>
                                                                    <li><a href="#"><span>Last 6 Months</span></a></li>
                                                                    <li><a href="#"><span>Last 1 Years</span></a></li>
                                                                </ul>
                                                            </div> --}}
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-reports"></em><span>Buat Laporan</span>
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
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Produksi</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount">100</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrders"></canvas>
                                                            </div>
                                                        </div>
                                                        <div class="info"><span class="change up text-danger"><em
                                                                    class="icon ni ni-arrow-long-up"></em>4.63%</span><span>
                                                                Today</span></div>
                                                    </div>
                                                </div>{{-- .card-inner --}}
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
                                                            <th>No. PO</th>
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
                                                            <td>X.NMSATFRD0084</td>
                                                            <td>CL - Cloves</td>
                                                            <td>KDK - Kadek</td>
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
                                                            <td><a href="{{ route('detail-produksi') }}"
                                                                    class="btn btn-primary">Detail</a></td>
                                                        </tr>

                                                        <tr>
                                                            <td>X.NMSATFRD0085</td>
                                                            <td>CLHPS - Cloves HPS</td>
                                                            <td>ANT - Anton</td>
                                                            <td>B</td>
                                                            <td>Charlie</td>
                                                            <td><span
                                                                    class="badge badge-md bg-warning text-white border-white round-lg">Shift
                                                                    2</span></td>
                                                            <td>Suratno</td>
                                                            <td>
                                                                Elfath <br>
                                                                <em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                            </td>
                                                            <td><a href="{{ route('detail-produksi') }}"
                                                                    class="btn btn-primary">Detail</a></td>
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

    <div class="modal fade" tabindex="-1" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Laporan</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label" for="email-address">Supplier</label>
                            <div class="form-control-wrap">
                                <select class="form-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled>- Pilih Supplier -</option>
                                    <option value="x">KDK - Kadek</option>
                                    <option value="y">ANT - Anton / Poppy</option>
                                    <option value="z">CRS - Cristian</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg" data-search="on">
                                            <option value="default_option" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label">No. PO</label>
                                    <input type="text" class="form-control" id="pay-amount" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <label class="form-label" for="email-address">Line</label>
                            <div class="form-control-wrap">
                                <select class="form-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled>- Pilih Team Lead -</option>
                                    <option value="a">A</option>
                                    <option value="b">B</option>
                                    <option value="c">C</option>
                                    <option value="d">D</option>
                                    <option value="e">E</option>
                                    <option value="f">F</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="default-07">Anggota Line</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg" data-search="on" multiple>
                                            <option value="option_select0" disabled>- Pilih Anggota -</option>
                                            <option value="option_select1">Brandon</option>
                                            <option value="option_select2">Charlie</option>
                                            <option value="option_select2">Sugestian</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Leader</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg" data-search="on">
                                            <option value="default_option" disabled>- Pilih Team Lead -</option>
                                            <option value="x">Enrico</option>
                                            <option value="y">Alfin</option>
                                            <option value="z">Elfath</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-label" for="email-address">Shift</label>
                            <div class="form-control-wrap">
                                <select class="form-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled>- Pilih Shift -</option>
                                    <option value="x">Shift 1 (08.00 - 16.00 WIB)</option>
                                    <option value="x">Shift 2 (15.00 - 20.00 WIB)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email-address">Supervisor</label>
                            <div class="form-control-wrap">
                                <select class="form-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled>- Pilih Supervisor -</option>
                                    <option value="x">Reky</option>
                                    <option value="x">Elmasalafi</option>
                                    <option value="x">Maulana</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection




@section('script')
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script>
@endsection
