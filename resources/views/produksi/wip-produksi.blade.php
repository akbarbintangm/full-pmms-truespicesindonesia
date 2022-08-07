@extends('layouts.app')

@section('title-page')
    Bahan Baku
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
@endsection
@section('produksi-harian-data-menu-item')
@endsection
@section('produksi-harian-report-menu-item')
@endsection
@section('produksi-wip-menu-item')
    active current-page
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
                                        <h3 class="nk-block-title page-title">WIP Produksi</h3>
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
                                                                class="icon ni ni-plus-c"></em><span>Buat WIP Produksi</span>
                                                        </button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-warning"><em
                                                                class="icon ni ni-printer"></em><span>Export</span>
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
                                                            <h6 class="title">Total Finish Goods</h6>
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
                                                            <th>Nama Produk</th>
                                                            <th>Kode</th>
                                                            <th>Tgl. Produksi</th>
                                                            <th>Berat Bruto (Kg)</th>
                                                            <th>Berat Sak (Kg)</th>
                                                            <th>Berat Netto (Kg)</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Nutmeg ABCD</td>
                                                            <td>Y.NMAB.VSS.001/160522/Ai.1/001</td>
                                                            <td>{{ date('d M Y') }}</td>
                                                            <td>25,2 Kg</td>
                                                            <td>0,2 Kg</td>
                                                            <td>25,0 Kg</td>
                                                            <td>
                                                                Elfath <br>
                                                                <em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span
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
                                                                                    <a href="{{ route('detail-label-print') }}"
                                                                                        class="justify"><span><em
                                                                                                class="icon ni ni-eye mr-2"></em>View
                                                                                            Detail</span></a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="" data-toggle="modal"
                                                                                        data-target="#edit-modal"
                                                                                        class="justify">
                                                                                        <span><em
                                                                                                class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span></a>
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
                                                        {{-- <tr>
                                                            <td>X.CLFRD0002</td>
                                                            <td>{{ date('l, d F Y - g:i A') }}</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
                                                        </tr>
                                                        <tr>
                                                            <td>X.CLFRD0003</td>
                                                            <td>{{ date('l, d F Y - g:i A') }}</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
                                                        </tr> --}}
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
                    <h5 class="modal-title">Cetak Label</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">

                        <div class="form-group row">
                            <div class="col-xl-6 col-sm-6">
                                <label class="form-label" for="email-address">Bahan Baku</label>
                                <div class="form-control-wrap">
                                    <div class="form-control-select">

                                        <select class="form-control" id="bbSelect">
                                            <option value="default_option" disabled>- Pilih Bahan Baku -</option>
                                            <option value="CL">CL - Cloves</option>
                                            <option value="NMAB">NMAB - Nutmeg ABCD</option>
                                            <option value="MCF">MCF - Mace Whole FAQ</option>
                                            <option value="CHI">CHI - Chilli</option>
                                            <option value="KYT">KYT - Kunyit</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-6 col-sm-6">
                                <label class="form-label">Supplier</label>
                                <div class="form-control-wrap">
                                    <div class="form-control-select">

                                        <select class="form-control" data-search="on" id="supSelect">
                                            <option value="default_option" disabled>- Pilih Supplier -</option>
                                            <option value="KDK">KDK - Kadek</option>
                                            <option value="FRD">FRD - Ferdy</option>
                                            <option value="ANT">ANT - Anton</option>
                                            <option value="STV">STV - Steven</option>
                                            <option value="CRS">CRS - Christian</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-xl-6">
                                {{-- <div class="form-group"> --}}
                                <label class="form-label" for="default-06">No. PO</label>
                                <div class="form-control-wrap ">
                                    <input type="text" class="form-control" required id="inPO" placeholder="Cth: 0001">
                                </div>
                                {{-- </div> --}}
                            </div>
                            <div class="col-xl-6">
                                {{-- <div class="form-group"> --}}
                                <label class="form-label" for="default-06">Total Bag</label>
                                <div class="form-control-wrap ">
                                    <input type="text" class="form-control" required placeholder="Cth: 10">
                                </div>
                                {{-- </div> --}}
                            </div>
                        </div>



                        <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                    title="001 sebagai awal untuk penomoran PO"></em></span></label>
                        <div class="card card-preview">
                            <div class="card-inner text-center">
                                <h4><span class="h4">X</span>.<span class="h4"
                                        id="valBB">CL</span>.<span class="h4" id="valSup">FRD</span>.<span
                                        class="h4" id="valPO">0001</span></h4>
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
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
    {{-- <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script> --}}
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript">
    $(document).ready(function () {
        $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        $('#bbSelect').change(function() {
            $('#valBB').html($(this).val());
        }).change();
        $('#supSelect').change(function() {
            $('#valSup').html($(this).val());
        }).change();
        $('#inPO').keyup(function() {
            $('#valPO').html($('#inPO').val());
        });
    });
    <script>
@endsection
