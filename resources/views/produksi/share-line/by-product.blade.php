@extends('layouts.app')

@section('title-page')
    By Product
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
@endsection
@section('cutting-menu-item')
@endsection
@section('reproses-menu-item')
@endsection
@section('ultraviolet-menu-item')
@endsection
@section('by-product-menu-item')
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
                                        <h3 class="nk-block-title page-title">Data By Product</h3>
                                        <div class="nk-block-des text-soft">
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-secondary text-white" data-toggle="dropdown"><em
                                                                    class="icon ni ni-printer mr-2"></em>Export</a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li>
                                                                        <a href="#" class="justify"><span><em class="icon ni ni-file-pdf mr-2 "></em>PDF</span></a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="#" class="justify">
                                                                            <span><em class="icon ni ni-view-panel-sq mr-2"></em>Excel</span>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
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
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="row">
                                            <div class="col-lg">
                                                <div class="card card-bordered pricing text-center">
                                                    <div class="pricing-body">
                                                        <div class="pricing-media"> <img src="{{ asset('lib/images/finish-goods.svg') }}" alt="">
                                                        </div>
                                                        <div class="pricing-title w-220px mx-auto">
                                                            <h5 class="title total-finish">0</h5> <span class="sub-text">Total Finish
                                                                Goods (Y)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg">
                                                <div class="card card-bordered pricing text-center">
                                                    <div class="pricing-body">
                                                        <div class="pricing-media"> <img src="{{ asset('lib/images/reject.svg') }}" alt="">
                                                        </div>
                                                        <div class="pricing-title w-220px mx-auto">
                                                            <h5 class="title total-reject">0</h5> <span class="sub-text">Total Reject
                                                                (Z)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active tab-finish-toggler" data-toggle="tab" href="#tab-finish">Finish Goods</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-reject-toggler" data-toggle="tab" href="#tab-reject">Reject</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab-finish">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="text-center">No.</th>
                                                                        <th class="text-center">By Product</th>
                                                                        <th class="text-center">Label (Y)</th>
                                                                        <th class="text-center">Sisa Hasil</th>
                                                                        <th>Keterangan</th>
                                                                        <th class="text-center">Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">{{-- <tr>
                                                                        <td rowspan="3" class="text-center">1</td>
                                                                        <td rowspan="3" class="text-center">AB</td>
                                                                        <td class="text-center">
                                                                        </td>
                                                                        <td rowspan="3" class="text-center">0.6 Kg</td>
                                                                        <td rowspan="3">
                                                                            <strong>Elfath</strong><br>
                                                                            <em class="icon ni ni-calender-date mr-2"></em>{{ date('l, d M Y - H:i:s') }}
                                                                            WIB
                                                                        </td>
                                                                        <td rowspan="3" class="text-center">

                                                                        </td>
                                                                    </tr>
                                                                    <tr class="text-center">
                                                                        <td>Y.AB.EFT.1/060922/Ai.1/1 <br><span class="badge badge-outline-secondary">25
                                                                                Kg</span></td>
                                                                    </tr>
                                                                    <tr class="text-center">
                                                                        <td>Y.AB.EFT.1/060922/Ai.1/1 <br><span class="badge badge-outline-secondary">25
                                                                                Kg</span></td>
                                                                    </tr> --}}</tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject">
                                                        <div class="row">
                                                            <div class="col-lg text-right">
                                                                <button type="button" class="print-all-reject btn mx-2 btn-danger mb-4" data-toggle="modal" data-target="#modal-print-z">
                                                                    <em class="icon ni ni-printer"></em>
                                                                    <span>Print Label (Z)</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-reject">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div class="custom-control custom-control-sm custom-checkbox">
                                                                                <input autocomplete="off" type="checkbox" class="custom-control-input reject-check-all form-control"
                                                                                    id="reject-check-all">
                                                                                <label class="custom-control-label" for="reject-check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        <th>No.</th>
                                                                        <th>Label (Z)</th>
                                                                        <th>By Product</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        {{-- <th class="text-center">Susut (Kg)</th>
                                                                        <th class="text-center">Aksi</th> --}}
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">{{-- <tr>
                                                                        <td rowspan="3" class="text-center">1</td>
                                                                        <td rowspan="3" class="text-center">Z.KUE.EFT.1/060922/A</td>
                                                                        <td class="text-center">BWP</td>
                                                                        <td rowspan="3" class="text-center">30.0 Kg</td>
                                                                        <td rowspan="3" class="text-center">0.6 Kg</td>

                                                                        <td rowspan="3" class="text-center">
                                                                            <button type="button" class="btn btn-secondary">
                                                                                <em class="icon ni ni-eye mr-2"></em>
                                                                                Detail
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="text-center">
                                                                        <td class="text-center">Debu</td>

                                                                    </tr>
                                                                    <tr class="text-center">
                                                                        <td class="text-center">Jamur</td> --}} </tr>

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
                    </div>
                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>

    {{-- <div class="modal fade" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah By-Product</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-control-wrap row">
                        <div class="input-group col-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><em class="icon ni ni-hash"></em>
                                </span>
                            </div>
                            <input autocomplete="off" type="number" name="id" id="id" class="form-control" hidden>
                            <input autocomplete="off" type="number" name="berat_sak" id="berat_sak_update" class="form-control"
                                placeholder="P/01" disabled>
                        </div>
                        <div class="input-group col-lg">
                            <input autocomplete="off" type="number" name="id" id="id" class="form-control" hidden>
                            <input autocomplete="off" type="number" name="berat_sak" id="berat_sak_update" class="form-control"
                                placeholder="Cth: 10">
                            <div class="input-group-append">
                                <span class="input-group-text">By-Product
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-save-sack-weight btn btn-lg btn-primary">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="edit-modal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Karung</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                        <div class="alert-text">
                            <h6>Attention</h6>
                            <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> 1 By-Product Maks.
                                <strong>6</strong> Karung</small> <br>
                            <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> Status : <span
                                    class="badge badge-outline-info">Available</span></small>
                        </div>
                    </div>
                    <div class="form-group"> <label class="form-label">Jumlah Karung</label>
                        <div class="form-control-wrap number-spinner-wrap">
                            <button class="btn btn-icon btn-outline-light number-spinner-btn number-minus"
                                data-number="minus"><em class="icon ni ni-minus"></em>
                            </button>
                            <input autocomplete="off" type="number" class="form-control number-spinner" value="4">
                            <button class="btn btn-icon btn-outline-light number-spinner-btn number-plus"
                                data-number="plus"><em class="icon ni ni-plus"></em>
                            </button>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-update-sack-weight btn btn-lg btn-primary">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        function reloadTotalFinishUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-finish-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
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

        function reloadTotalRejectUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-reject-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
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
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadTotalFinishUltraviolet();
            reloadTotalRejectUltraviolet();
            var table_finish = $('.table-finish').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-finish-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'produk_bahan_baku',
                        name: 'ultraviolets.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'ultraviolets.label_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sisa_hasil',
                        name: 'ultraviolets.sisa_hasil_berat',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                rowsGroup: [0, 1, 3]
            });
            var table_reject = $('.table-reject').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-reject-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'label_ultraviolet',
                        name: 'ultraviolets.label_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'produk_bahan_baku',
                        name: 'ultraviolets.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'netto',
                        name: 'ultraviolets.berat_netto_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    /*{
                        data: 'susut',
                        name: 'susut',
                        orderable: true,
                        searchable: true
                    }, */
                    /* {
                        data: 'keterangan',
                        name: 'keterangan',
                        orderable: false,
                        searchable: false
                    }, */
                    /* {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    } */
                ],
                rowsGroup: [0, 1]
            });
            $('.tab-finish-toggler').on('click', function() {
                reloadTotalFinishUltraviolet();
                reloadTotalRejectUltraviolet();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
            });
            $('.tab-reject-toggler').on('click', function() {
                reloadTotalFinishUltraviolet();
                reloadTotalRejectUltraviolet();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
            });
            $(document).on('click', '.print-all-finish', function(e) {
                e.preventDefault();
                var new_checksackdata = $(this).data('idx');
                var url_print_all = '{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}';
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil Print Finish UV Beberapa Label',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $('.table tbody').on('click', '.reject-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.reject-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .reject-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-reject').prop('disabled', !status_print);
            });
            $(document).on('click', '.reject-check-all', function() {
                var checkAll = $('.reject-check-all').prop('checked');
                if (checkAll) {
                    $('.reject-checker').prop('checked', true);
                    $('.print-all-reject').removeAttr('disabled', 'disabled');
                } else {
                    $('.reject-checker').prop('checked', false);
                    $('.print-all-reject').attr('disabled', 'disabled');
                }
            });
            $(document).on('click', '.print-all-reject', function(e) {
                e.preventDefault();
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('idx'));
                });
                var url_print_all =
                    "{{ route('print-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadTotalFinishUltraviolet();
                reloadTotalRejectUltraviolet();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil Print Reject UV Beberapa Label',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
        });
    </script>
@endsection
