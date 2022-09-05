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
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                            <th>Kode Pallet</th>
                                                            <th>Status</th>
                                                            <th>Total Karung</th>
                                                            <th>Finish Goods (By Product)</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><span class="badge badge-dim bg-transparent p-1"><em
                                                                        class="icon ni ni-layer mr-1"></em>P/01</span>
                                                            </td>
                                                            <td><span class="badge badge-outline-success">Available</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-dim bg-transparent p-1"><em
                                                                        class="icon ni ni-caution mr-1"></em>Belum Ada
                                                                    Data</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-dim bg-transparent p-1"><em
                                                                        class="icon ni ni-caution mr-1"></em>Belum Ada
                                                                    Data</span>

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
                                                            <td><span class="badge badge-dim bg-transparent p-1"><em
                                                                        class="icon ni ni-layer mr-1"></em>P/02</span></td>
                                                            <td><span class="badge badge-outline-success">Available</span>
                                                            </td>
                                                            <td>
                                                                4 Karung
                                                            </td>

                                                            <td>
                                                                <button type="button" data-toggle="modal" data-target="#modal-detail-pallet"
                                                                    class="btn btn-primary"><em
                                                                        class="icon ni ni-dot-box-fill mr-1"></em>Lihat
                                                                    Detail</button>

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
                                                            <td><span class="badge badge-dim bg-transparent p-1"><em
                                                                        class="icon ni ni-layer mr-1"></em>P/03</span></td>
                                                            <td><span class="badge badge-outline-danger">Full</span>
                                                            </td>
                                                            <td>
                                                                6 Karung
                                                            </td>

                                                            <td>
                                                                <button type="button" data-toggle="modal" data-target="#modal-detail-pallet"
                                                                    class="btn btn-primary"><em
                                                                        class="icon ni ni-dot-box-fill mr-1"></em>Lihat
                                                                    Detail</button>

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
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cari Finish Goods</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                        <div class="alert-text">
                            <h6>Attention</h6>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> 1 Pallet Maks. 6 Karung <br>
                                <em class="icon ni ni-bullet-fill mr-1"></em> Status : <span
                                    class="badge badge-outline-success">Available</span>
                            </small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email-address">Label (Y)</label>
                        <div class="form-control-wrap">
                            <select name="label" id="label" class="form-select form-control form-control-lg"
                                data-max="6" data-search="on" multiple>
                                <option value="default_option" disabled>- Cari Label -</option>
                                <option value="KDK">Y.NMAB.VSS.002/160522/Ai.1/001</option>
                                <option value="KDK">Y.NMAB.VSS.002/160522/Ai.1/002</option>
                                <option value="KDK">Y.NMAB.VSS.002/160522/Ai.1/003</option>
                                <option value="KDK">Y.NMAB.VSS.002/160522/Ai.1/004</option>
                                <option value="KDK">Y.NMAB.VSS.002/160522/Ai.1/005</option>
                                <option value="KDK">Y.NMAB.VSS.002/160522/Ai.1/006</option>
                                <option value="KDK">Y.NMAB.VSS.002/160522/Ai.1/007</option>
                                <option value="KDK">Y.NMSS.VSS.002/160522/Ai.1/001</option>
                                <option value="KDK">Y.NMSS.VSS.002/160522/Ai.1/002</option>
                                <option value="KDK">Y.NMSS.VSS.002/160522/Ai.1/003</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pallet Number</label>
                        <div class="form-control-wrap">
                            <div class="form-control-select">
                                <select class="form-control form-control-lg" data-search="on" id="supSelect">
                                    <option value="default_option" disabled>- Pilih Kode Pallet -</option>
                                    <option value="KDK">P/01</option>
                                    <option value="KDK">P/02</option>
                                    <option value="KDK">P/03</option>
                                    <option value="KDK">P/04</option>
                                    <option value="KDK">P/05</option>
                                    <option value="KDK">P/06</option>
                                    <option value="KDK">P/07</option>
                                    <option value="KDK">P/08</option>
                                    <option value="KDK">P/09</option>
                                    <option value="KDK">P/10</option>
                                </select>
                            </div>
                        </div>
                    </div>



                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal"
                            class="btn btn-lg btn-outline-light">Batal</button>
                        <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-detail-pallet">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pallet - P/03</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                        <div class="alert-text">
                            <h6>Attention</h6>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> 1 Pallet Maks. 6 Karung <br>
                                <em class="icon ni ni-bullet-fill mr-1"></em> Status : <span
                                    class="badge badge-outline-danger">Full</span>
                            </small>
                        </div>
                    </div>
                    <div class="card card-preview">
                        <div class="card-inner">
                            <div class="table-responsive-xl">
                                <table class="display table w-100">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Label (Y)</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-body">
                                        <tr>
                                            <td>1</td>
                                            <td>Y.NMAB.VSS.002/160522/Ai.1/001</td>
                                            <td><span class="badge badge-success">Lolos UV</span></td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Y.NMAB.VSS.002/160522/Ai.1/002</td>
                                            <td><span class="badge badge-success">Lolos UV</span></td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Y.NMAB.VSS.002/160522/Ai.1/003</td>
                                            <td><span class="badge badge-success">Lolos UV</span></td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Y.NMAB.VSS.002/160522/Ai.1/004</td>
                                            <td><span class="badge badge-success">Lolos UV</span></td>
                                        </tr>
                                        <tr>
                                            <td>5</td>
                                            <td>Y.NMAB.VSS.002/160522/Ai.1/005</td>
                                            <td><span class="badge badge-success">Lolos UV</span></td>
                                        </tr>
                                        <tr>
                                            <td>6</td>
                                            <td>Y.NMAB.VSS.002/160522/Ai.1/006</td>
                                            <td><span class="badge badge-success">Lolos UV</span></td>
                                        </tr>
                                       

                                    </tbody>
                                </table>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';

            $('.label-select').select2({
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('label-transfer-produksi') }}',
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
