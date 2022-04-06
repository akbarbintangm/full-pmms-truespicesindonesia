@extends('layouts.app')

@section('body')
    ui-rounder npc-default has-sidebar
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
                                        <h3 class="nk-block-title page-title">Detail Produksi</h3>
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
                                                                class="icon ni ni-reports"></em><span>Tambah Bahan
                                                                Baku</span>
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
                                                                    1 (08.00 - 16.00 WIB)</span></td>
                                                            <td>Karjo</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
                                                        </tr>

                                                        <tr>
                                                            <td>X.NMSATFRD0085</td>
                                                            <td>CLHPS - Cloves HPS</td>
                                                            <td>ANT - Anton</td>
                                                            <td>B</td>
                                                            <td>Charlie</td>
                                                            <td><span
                                                                    class="badge badge-md bg-warning text-white border-white round-lg">Shift
                                                                    2 (16.00 - 22.00 WIB)</span></td>
                                                            <td>Suratno</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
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
                    <h5 class="modal-title">Tambah Bahan Baku</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <div class="card card-bordered">
                        <div class="card-inner">
                            <form action="#" class="nk-wizard nk-wizard-simple is-alter">
                                <div class="nk-wizard-head">
                                    <h5>Tambah Bahan Baku</h5>
                                </div>
                                <div class="nk-wizard-content">
                                    <div class="row gy-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="email-address">No. Batch Bahan
                                                    Baku</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select form-control form-control-lg"
                                                        data-search="on">
                                                        <option value="default_option" disabled>- Cari No. Batch -</option>
                                                        <option value="x">X.NMSATFRD0084</option>
                                                        <option value="y">X.NMSATFRD0085</option>
                                                        <option value="z">X.NMSATFRD0086</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="email-address">Berat Bahan (Kg)</label>
                                                <div class="form-control-wrap ">
                                                    <input type="text" class="form-control" required
                                                        placeholder="Cth: 10">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-email-address">Email Address</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" data-msg="Required" data-msg-email="Wrong Email"
                                                        class="form-control required email" id="fw-email-address"
                                                        name="fw-email-address" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-mobile-number">Mobile Number</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" data-msg="Required" class="form-control required"
                                                        id="fw-mobile-number" name="fw-mobile-number" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-nationality">Country</label>
                                                <div class="form-control-wrap ">
                                                    <div class="form-control-select">
                                                        <select class="form-control required" data-msg="Required"
                                                            id="fw-nationality" name="fw-nationality" required>
                                                            <option value="us">United State</option>
                                                            <option value="uk">United KingDom</option>
                                                            <option value="fr">France</option>
                                                            <option value="ch">China</option>
                                                            <option value="cr">Czech Republic</option>
                                                            <option value="cb">Colombia</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- .col -->
                                    </div>
                                </div>
                                <div class="nk-wizard-head">
                                    <h5>Step 2</h5>
                                </div>
                                <div class="nk-wizard-content">
                                    <div class="row gy-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-username">Username</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" data-msg="Required" class="form-control required"
                                                        id="fw-username" name="fw-username" required>
                                                </div>
                                            </div>
                                        </div><!-- .col -->
                                    </div><!-- .row -->
                                    <div class="row gy-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-password">Password</label>
                                                <div class="form-control-wrap">
                                                    <input type="password" data-msg="Required"
                                                        class="form-control required" id="fw-password" name="fw-password"
                                                        required>
                                                </div>
                                            </div>
                                        </div><!-- .col -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-re-password">Re-Password</label>
                                                <div class="form-control-wrap">
                                                    <input type="password" data-msg="Required"
                                                        class="form-control required" id="fw-re-password"
                                                        name="fw-re-password" required>
                                                </div>
                                            </div>
                                        </div><!-- .col -->
                                        <div class="col-md-12">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" data-msg="Required"
                                                    class="custom-control-input required" name="fw-policy" id="fw-policy"
                                                    required>
                                                <label class="custom-control-label" for="fw-policy">I agreed Terms and
                                                    policy</label>
                                            </div>
                                        </div>
                                    </div><!-- .row -->
                                </div>
                                <div class="nk-wizard-head">
                                    <h5>Step 3</h5>
                                </div>
                                <div class="nk-wizard-content">
                                    <div class="row gy-2">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-token-address">Token Address</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" data-msg="Required" class="form-control required"
                                                        id="fw-token-address" name="fw-token-address" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">I want to contribute</label>
                                            <ul class="d-flex flex-wrap g-2">
                                                <li>
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" data-msg="Required"
                                                            class="custom-control-input required" name="fw-ethcount"
                                                            id="fw-lt1eth" required>
                                                        <label class="custom-control-label" for="fw-lt1eth">Less than 1
                                                            ETH</label>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" data-msg="Required"
                                                            class="custom-control-input required" name="fw-ethcount"
                                                            id="fw-ov1eth" required>
                                                        <label class="custom-control-label" for="fw-ov1eth">Over than 1
                                                            ETH</label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="fw-telegram-username">Telegram
                                                    Username</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" data-msg="Required" class="form-control required"
                                                        id="fw-telegram-username" name="fw-telegram-username" required>
                                                </div>
                                            </div>
                                        </div><!-- .col -->
                                    </div><!-- .row -->
                                </div>
                            </form>
                        </div>
                    </div>
                    <form action="#" class="form-validate is-alter">

                        <div class="row">
                            <div class="col-xl-6">

                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Jam Masuk</label>
                                    <div class="form-control-wrap">
                                        <input type="time" class="form-control" id="outlined-time-picker">
                                    </div>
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
    <script src="{{ asset('lib/js/bundle.js') }}"></script>
    <script src="{{ asset('lib/js/scripts.js') }}"></script>
@endsection
