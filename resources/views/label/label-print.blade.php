@extends('layouts.app')

@section('title-page')
    Incoming Goods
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
    active current-page
@endsection
@section('label-menu-content')
    menu-active
@endsection
@section('label-menu')
    active
@endsection
@section('label-baku-menu-item')
    active current-page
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
@endsection
@section('produksi-menu-content')
@endsection
@section('produksi-menu')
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
                                        <h3 class="nk-block-title page-title">Data Incoming Bahan Baku</h3>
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
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat Label</span>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="modal" data-target="#print"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
                                                                </em>Export</a>
                                                        </div>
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
                                                            <h6 class="title">Total Kedatangan</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-label">{{ $countTotalLabel }}
                                                            </div>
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
                                            <div class="card-inner table-responsive-xl">
                                                <table class="{{-- datatable-init --}} table w-100">
                                                    <thead>
                                                        <tr>
                                                            {{-- <th>No. Urut</th> --}}
                                                            <th>Label</th>
                                                            <th>Berat Estimasi (Kg)</th>
                                                            <th>Keterangan</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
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

    <audio id="success" src="{{ asset('lib/images/success.mp3') }}" preload="auto"></audio>
    <audio id="error" src="{{ asset('lib/images/error.mp3') }}" preload="auto"></audio>

    <div class="modal fade" tabindex="-1" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Label</h5>
                    <button href="#" class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- <form id="formAdd" action="{{ route('tambah-label-print') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf --}}
                    <div class="form-group row">
                        <div class="col-xl-6 col-sm-6">
                            <label class="form-label" for="email-address">Bahan Baku</label>
                            <div class="form-control-wrap">
                                <select name="bahan_baku" class="" id="bbSelect" data-search="on">
                                    <option value="default_option" disabled>- Pilih Bahan Baku -</option>
                                    @if (empty($listRawMaterial))
                                        {{-- Empty State --}}
                                    @else
                                        @foreach ($listRawMaterial as $listRawMaterial)
                                            <option value="{{ $listRawMaterial->kode_bahan_baku }}">
                                                {{ $listRawMaterial->nama_bahan_baku }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-6 col-sm-6">
                            <label class="form-label">Supplier</label>
                            <div class="form-control-wrap">
                                <select name="supplier" class="form-control" data-search="on" id="supSelect">
                                    <option value="default_option" disabled>- Pilih Supplier -</option>
                                    @if (empty($listSupplier))
                                        {{-- Empty State --}}
                                    @else
                                        @foreach ($listSupplier as $listSupplier)
                                            <option value="{{ $listSupplier->kode_supplier }}">
                                                {{ $listSupplier->nama_supplier }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">No. PO</label>
                            <div class="form-control-wrap ">
                                <input name="no_po" type="text" class="form-control" required id="inPO"
                                    placeholder="Cth: 0001">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">Berat Estimasi</label>
                            <div class="form-control-wrap ">
                                <input name="berat_estimasi" id="berat_estimasi" type="text" class="form-control"
                                    required placeholder="Cth: 10 Kg">
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                title="001 sebagai awal untuk penomoran PO"></em></span></label>
                    <div class="card card-preview">
                        <div class="card-inner text-center">
                            <h4>
                                <span class="h4">X</span>.<span class="h4"id="valBB">CL</span>.<span
                                    class="h4" id="valSup">FRD</span>.<span class="h4"
                                    id="valPO">0</span>
                            </h4>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-save-label btn btn-lg btn-primary">Simpan</button>
                    </div>
                    {{-- </form> --}}
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="modal-edit">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Label</h5>
                    <button href="#" class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- With Footer Header -->

                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Lama</div>
                        <div class="card-inner">
                            <div class="form-group row">
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <div class="form-control-wrap">
                                            <input disabled name="" id="bbSelectDisabled" type="text"
                                                class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Supplier</label>
                                    <div class="form-control-wrap">
                                        <div class="form-control-wrap">
                                            <input disabled name="" id="supSelectDisabled" type="text"
                                                class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">No. PO</label>
                                    <div class="form-control-wrap">
                                        <input disabled name="" id="inPODisabled" type="text"
                                            class="form-control">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">Berat Estimasi</label>
                                    <div class="form-control-wrap ">
                                        <input disabled name="" id="estimasiDisabled" type="text"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                            <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                        title="001 sebagai awal untuk penomoran PO"></em></span></label>
                            <div class="card card-preview bg-secondary text-light">
                                <div class="card-inner text-center text-light">
                                    <h4 class="text-light">
                                        <span class="h4 text-light labelDisabled"></span>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Baru</div>
                        <div class="card-inner">
                            <div class="form-group row">
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select name="bahan_baku" class="form-control js-select2" id="bbSelectUpdate"
                                            data-search="on">
                                            <option value="default_option" disabled selected>- Pilih Bahan Baku -
                                            </option>
                                            @if (empty($listRawMaterials2))
                                                {{-- Empty State --}}
                                            @else
                                                @foreach ($listRawMaterials2 as $listRawMaterials2)
                                                    <option value="{{ $listRawMaterials2->kode_bahan_baku }}">
                                                        {{ $listRawMaterials2->nama_bahan_baku }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Supplier</label>
                                    <div class="form-control-wrap">
                                        <select name="supplier" class="form-control" data-search="on"
                                            id="supSelectUpdate">
                                            <option value="default_option" disabled selected>- Pilih Supplier -
                                            </option>
                                            @if (empty($listSuppliers2))
                                                {{-- Empty State --}}
                                            @else
                                                @foreach ($listSuppliers2 as $listSuppliers2)
                                                    <option value="{{ $listSuppliers2->kode_supplier }}">
                                                        {{ $listSuppliers2->nama_supplier }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">No. PO</label>
                                    <div class="form-control-wrap">
                                        <input name="no_po" id="inPOUpdate" type="text" class="form-control"
                                            required placeholder="Cth: 0001">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">Berat Estimasi</label>
                                    <div class="form-control-wrap ">
                                        <input name="berat_estimasi" id="berat_estimasi_update" type="text"
                                            class="form-control" required placeholder="Cth: 10 Kg">
                                    </div>
                                </div>
                            </div>
                            <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                        title="001 sebagai awal untuk penomoran PO"></em></span></label>
                            <div class="card card-preview">
                                <div class="card-inner text-center">
                                    <h4>
                                        <span class="h4">X</span>.<span class="h4"
                                            id="valBBUpdate">XX</span>.<span class="h4"
                                            id="valSupUpdate">XXX</span>.<span class="h4"
                                            id="valPOUpdate">0000</span>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    {{-- <form id="formEdit" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                                @csrf --}}

                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-update-label btn btn-lg btn-primary">Simpan</button>
                    </div>

                </div>

                {{-- </form> --}}
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>

        </div>
    </div>
    </div>

    </div>
    </div>
    </div>

    <div class="modal fade" tabindex="-1" id="print">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Incoming Bahan Baku</h5>
                    <button href="#" class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Tanggal Kedatangan</label>
                            <div class="input-group form-control-wrap">
                                <div class="input-daterange date-picker-range input-group"> <input type="text"
                                        class="form-control" />
                                    <div class="input-group-addon">TO</div> <input type="text" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="form-control" data-search="on">
                                    <option value="" selected disabled>- Pilih Label -</option>
                                    <option value="">Label 1</option>
                                    <option value="">Label 2</option>
                                    <option value="">Label 3</option>
                                    <option value="">Label 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em
                                            class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-success"><em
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>

        var success = new Audio('lib/images/success.mp3');
        var error = new Audio('lib/images/error.mp3');
        $(document).ready(function() {
            $('#bbSelect').SumoSelect({
                search: true,
                searchText: 'Search Label',
                placeholder: 'Select Label'
            });
        });
        $(document).ready(function() {
            $('#supSelect').SumoSelect({
                search: true,
                searchText: 'Search Label',
                placeholder: 'Select Label'
            });
        });
        $(document).ready(function() {
            $('#bbSelectUpdate').SumoSelect({
                search: true,
                searchText: 'Search Label',
                placeholder: 'Select Label'
            });
        });
        $(document).ready(function() {
            $('#supSelectUpdate').SumoSelect({
                search: true,
                searchText: 'Search Label',
                placeholder: 'Select Label',
            });
        });

        function reloadCountLabel(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-label-print') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-label').html();
                },
                success: function(data) {
                    $('.count-total-label').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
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
            $('#bbSelect').change(function() {
                $('#valBB').html($(this).val());
            }).change();
            $('#supSelect').change(function() {
                $('#valSup').html($(this).val());
            }).change();
            $('#inPO').keyup(function() {
                $('#valPO').html($('#inPO').val());
            });
            $('#bbSelectUpdate').change(function() {
                $('#valBBUpdate').html($(this).val());
            }).change();
            $('#supSelectUpdate').change(function() {
                $('#valSupUpdate').html($(this).val());
            }).change();
            $('#inPOUpdate').keyup(function() {
                $('#valPOUpdate').html($('#inPOUpdate').val());
            });
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('all-label-print') }}",
                columns: [
                    //{data: 'id', name: 'labels.id', orderable:true, searchable:false},
                    {
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_estimasi',
                        name: 'labels.berat_estimasi',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'labels.created_by',
                        orderable: true,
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

            $(document).on('click', '.edit-data', function() {
                var id = $(this).data('id');
                var label = $(this).data('label');
                var label_barcode = $(this).data('label-barcode');
                var berat_estimasi = $(this).data('berat-estimasi');
                var no_po = $(this).data('no-po');
                var bahan_baku = $(this).data('bahan-baku');
                var supplier = $(this).data('supplier');
                var nama_bahan_baku = $(this).data('nama-bahan-baku');
                var nama_supplier = $(this).data('nama-supplier');
                $('.labelDisabled').html('X.' + bahan_baku + '.' + supplier + '.' + no_po);
                $('#bbSelectDisabled').val(bahan_baku + ' - ' + nama_bahan_baku);
                $('#supSelectDisabled').val(supplier + ' - ' + nama_supplier);
                $('#inPODisabled').val(no_po);
                $('#estimasiDisabled').val(berat_estimasi + ' Kg');
                var url = '{{ route('update-label-print', ':id') }}';
                url = url.replace(':id', id);
                $('.button-update-label').on('click', function() {
                    var bahan_baku = $('#bbSelectUpdate').val();
                    var supplier = $('#supSelectUpdate').val();
                    var no_po = $('#inPOUpdate').val();
                    var berat_estimasi = $('#berat_estimasi_update').val();
                    $.ajax({
                        url: url,
                        method: 'GET',
                        enctype: 'multipart/form-data',
                        data: {
                            id: id,
                            bahan_baku: bahan_baku,
                            supplier: supplier,
                            no_po: no_po,
                            berat_estimasi: berat_estimasi
                        },
                        async: false,
                        dataType: 'json',
                        beforeSend: function() {},
                        success: function(data) {
                            if (data.code == 0) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'error',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 5000,
                                    toast: true
                                });
                                error.play();

                            } else if (data.code == 1) {
                                $('#bbSelect').val('- Pilih Bahan Baku -');
                                $('#supSelect').val('- Pilih Supplier -');
                                $('#inPO').val('');
                                $('#berat_estimasi').val('');
                                $('.button-close-modal').trigger('click');
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
                                reloadDotsNotifications();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'success',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    toast: true
                                });
                                success.play();
                            }
                        },
                        error: function(data, xhr, status, error) {
                            errorMessageToast();
                                error.play();

                        }
                    });
                });
            });
            $(document).on('click', '.delete-data', function() {
                var id = $(this).data('id');
                var url = '{{ route('hapus-label-print', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus label ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            method: 'GET',
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                            },
                            async: false,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountLabel();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 5000,
                                        toast: true
                                    });
                                    error.play();
                                } else if (data.code == 1) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountLabel();
                                    reloadDotsNotifications();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    success.play();
                                }
                            },
                            error: function(data, xhr, status, error) {
                                errorMessageToast();
                                error.play();
                            }
                        });
                    } else if (result.isDenied) {
                        reloadCountLabel();
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Data tidak dihapus',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true
                        });
                        error.play();
                    }
                });
            });
            $('.button-save-label').on('click', function() {
                var bahan_baku = $('#bbSelect').val();
                var supplier = $('#supSelect').val();
                var no_po = $('#inPO').val();
                var berat_estimasi = $('#berat_estimasi').val();
                $.ajax({
                    url: '{{ route('tambah-label-print') }}',
                    method: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        bahan_baku: bahan_baku,
                        supplier: supplier,
                        no_po: no_po,
                        berat_estimasi: berat_estimasi
                    },
                    async: false,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountLabel();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            error.play();
                        } else if (data.code == 1) {
                            $('#bbSelect').val('- Pilih Bahan Baku -');
                            $('#supSelect').val('- Pilih Supplier -');
                            $('#inPO').val('');
                            $('#berat_estimasi').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountLabel();
                            reloadDotsNotifications();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            success.play();
                        }
                    },
                    error: function(data, xhr, status, error) {
                        errorMessageToast();
                        error.play();
                    }
                });
            });
        });
    </script>
@endsection
