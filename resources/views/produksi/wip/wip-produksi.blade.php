@extends('layouts.app')

@section('title-page')
    WIP
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('wip-menu-item')
    active current-page
@endsection
@section('wip-menu-content')
    menu-active
@endsection
@section('wip-menu')
    active
@endsection
@section('wip-data-menu-item')
    active current-page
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
                                        <h3 class="nk-block-title page-title">Work In Progress</h3>
                                        <div class="nk-block-des text-soft">
                                            {{-- <p>Welcome to TruSpices</p> --}}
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
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat WIP
                                                                Produksi</span>
                                                        </button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-secondary"><em
                                                                class="icon ni ni-printer"></em><span>Export</span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                        
                                                            <th>Label (Y)</th>
                                                            <th>Kode Pallet</th>
                                                            <th>Total Karung</th>
                                                            <th>Finish Goods (By Product)</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Y.NMAB.VSS.001/160522/Ai.1/001</td>
                                                            <td><span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>P/1</span></td>

                                                            <td>
                                                                <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-caution mr-1"></em>Belum Ada data</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-caution mr-1"></em>Belum Ada data</span>

                                                            </td>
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
                                                                                    <a href=""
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
                                                        <tr>
                                                            <td>Y.NMAB.VSS.002/160522/Ai.1/001</td>
                                                            <td><span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>P/1</span></td>
                                                            <td>
                                                                100 Karung
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-primary"><em class="icon ni ni-dot-box-fill mr-1"></em>Lihat Detail</button>

                                                            </td>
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
                                                                                    <a href=""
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
                                                    </tbody>
                                                </table>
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

    <div class="modal fade" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cetak Label</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-xl-6 col-sm-6">
                            <label class="form-label" for="email-address">Bahan Baku</label>
                            <div class="form-control-wrap">
                                <div class="form-control-select">
                                    <select class="form-select form-control" id="bbSelect">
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
                                    <select class="form-select form-control" data-search="on" id="supSelect">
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
                            <label class="form-label" for="default-06">No. PO</label>
                            <div class="form-control-wrap ">
                                <input type="text" class="form-control" required id="inPO"
                                    placeholder="Cth: 0001">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">Total Bag</label>
                            <div class="form-control-wrap ">
                                <input type="text" class="form-control" required placeholder="Cth: 10">
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                title="001 sebagai awal untuk penomoran PO"></em></span></label>
                    <div class="card card-preview">
                        <div class="card-inner text-center">
                            <h4><span class="h4">X</span>.<span class="h4" id="valBB">CL</span>.<span
                                    class="h4" id="valSup">FRD</span>.<span class="h4"
                                    id="valPO">0001</span></h4>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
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
    </script>
@endsection
