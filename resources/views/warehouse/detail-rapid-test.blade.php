@extends('layouts.app')

@section('title-page')
    Rapid Test [ {{ $dataRapidTest->pallet_code }} ]
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('wip-menu-item')
@endsection
@section('wip-menu-content')
    menu-active
@endsection
@section('wip-menu')
    active
@endsection
@section('wip-data-menu-item')
@endsection
@section('rt-menu-item')
    active current-page
@endsection

@section('meta-link')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endsection

@section('content')
    @include('layouts.sidebar')
    <div class="nk-main">
        <div class="nk-wrap">
            @include('layouts.header')
            <div class="nk-content">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('rapid-test') }}"><em class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Rapid Test
                                        </h3>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu" href="#"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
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
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card card-bordered">
                                                    <div class="card-header border-bottom text-primary font-weight-bold bg-white">
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataRapidTest->pallet_code }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                {{-- <h5 class="card-title">{{ $dataRapidTest->pallet_code }}
                                                                </h5> --}}
                                                                <p class="card-text"><em class="icon ni ni-clock mr-2"></em>{{ date('l, d F Y', strtotime($dataRapidTest->date_rapid_test)) }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 text-right">
                                                                <h5 class="card-title">Total :
                                                                    <b class="count-total-detail-rapid-test">{{ $countDataDetailRapidTest }}</b> Karung
                                                                </h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-footer border-top text-muted">
                                                    <div class="row">
                                                        <div class="col-xl-4">
                                                        </div>
                                                        <div class="col-xl-8">
                                                            <p class="card-text my-1 text-right">
                                                                <em class="icon ni ni-user-alt mr-2"></em>{{ $dataRapidTest->created_by }}
                                                                <br><em class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s', strtotime($dataRapidTest->created_at)) }} WIB
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="card card-preview">
                                        <div class="card-inner">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                                                        <div class="alert-text">
                                                            <h6>Attention</h6>
                                                            <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> Scan
                                                                <strong>Label Barcode</strong> di field input dibawah ini.</small>
                                                            <div class="row mt-2">
                                                                <div class="col-lg-8">
                                                                    <input class="input-scan-rapid-test form-control form-control-lg" type="text">
                                                                </div>
                                                                <div class="col-lg-2  w-100">
                                                                    <button class="button-scan-rapid-test btn btn-secondary btn-lg btn-block"><i class="ni ni-scan"></i></button>
                                                                </div>
                                                                {{-- <div class="col-lg-4">
                                                                    <div class="input-group form-control-select">
                                                                        @if ($checkStatusDataDetailRapidTest == '' || $checkStatusDataDetailRapidTest == 10)
                                                                            <select class="form-control form-control-lg status-action-rapid-test" data-search="on" style="cursor: pointer;">
                                                                                <option disabled="disabled" selected="selected" value="default_option">- Pilih Status -</option>
                                                                                <option value="0">Tidak Lolos [Reprocess]</option>
                                                                                <option value="1">Lolos</option>
                                                                            </select>
                                                                            <div class="input-group-append">
                                                                                <button aria-expanded="false" class="button-action-rapid-test btn btn-lg btn-outline-secondary px-4" type="button"><em class="ni ni-check"></em></button>
                                                                                <button aria-expanded="false" class="reset-action-rapid-test btn btn-lg btn-outline-secondary d-none px-4" type="button"><em class="ni ni-redo"></em></button>
                                                                            </div>
                                                                        @else
                                                                            <select class="form-control form-control-lg status-action-rapid-test" data-search="on" disabled style="cursor: pointer;">
                                                                                @if ($checkStatusDataDetailRapidTest == 0)
                                                                                    <option disabled="disabled" value="default_option">- Pilih Status -</option>
                                                                                    <option selected value="0">Tidak Lolos [Reprocess]</option>
                                                                                    <option value="1">Lolos</option>
                                                                                @else
                                                                                    <option disabled="disabled" value="default_option">- Pilih Status -</option>
                                                                                    <option selected value="1">Lolos</option>
                                                                                    <option value="0">Tidak Lolos [Reprocess]</option>
                                                                                @endif
                                                                            </select>
                                                                            <div class="input-group-append">
                                                                                <button aria-expanded="false" class="reset-action-rapid-test btn btn-lg btn-outline-secondary px-4" type="button"><em class="ni ni-redo"></em></button>
                                                                                <button aria-expanded="false" class="button-action-rapid-test btn btn-lg btn-outline-secondary d-none px-4" type="button"><em class="ni ni-check"></em></button>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4 mt-2 mb-2 text-left">
                                                </div>
                                                <div class="col-lg-4 mt-2 mb-2 text-center">
                                                    <button class="button-finish-rapid-test btn btn-primary btn-lg btn-block"><i class="ni ni-check mr-2"></i> Selesaikan</button>
                                                </div>
                                                <div class="col-lg-4 mt-2 mb-2 text-right">
                                                    <button class="button-destroy-rapid-test btn btn-danger btn-lg btn-block" disabled><i class="ni ni-trash mr-2"></i> Hapus Karung</button>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs">
                                                <li class="nav-item">
                                                    <a class="nav-link active main tab-main" data-toggle="tab" href="#main">Utama</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link reprocess tab-reprocess" data-toggle="tab" href="#reprocess">Reproses</a>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane table-responsive-xl active" id="main">
                                                    <div class="row">
                                                        <div class="col-lg">
                                                        </div>
                                                        <div class="col-lg my-2 text-right">
                                                            <button class="btn btn-secondary" data-target="#print-main" data-toggle="modal"><em class="ni ni-printer mr-1"></em>Export</button>
                                                        </div>
                                                    </div>
                                                    <table class="w-100 table-main table">
                                                        <thead>
                                                            <tr>
                                                                <th>
                                                                    <div class="custom-control custom-control-sm custom-checkbox">
                                                                        <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                        <label class="custom-control-label" for="check-all"></label>
                                                                    </div>
                                                                </th>
                                                                <th>Label</th>
                                                                <th>Aksi Status Karung</th>
                                                                <th>Status Karung</th>
                                                                <th>Status</th>
                                                                <th>Save</th>
                                                                <th>Reset</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body"></tbody>
                                                    </table>
                                                </div>
                                                <div class="tab-pane table-responsive-xl" id="reprocess">
                                                    <div class="row">
                                                        <div class="col-lg">
                                                        </div>
                                                        <div class="col-lg my-2 text-right">
                                                            <button class="btn btn-secondary" data-target="#print-reproses" data-toggle="modal"><em class="ni ni-printer mr-1"></em>Export</button>
                                                        </div>
                                                    </div>
                                                    <table class="w-100 table-reprocess table-responsive table">
                                                        <thead>
                                                            <tr>
                                                                {{-- <th>
                                                                    <div class="custom-control custom-control-sm custom-checkbox">
                                                                        <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                        <label class="custom-control-label" for="check-all"></label>
                                                                    </div>
                                                                </th> --}}
                                                                <th>Label</th>
                                                                <th>Berat Awal (Kg)</th>
                                                                <th>Berat Diserahkan Produksi (Kg)</th>
                                                                <th>Berat Reproses UV (Kg)</th>
                                                                <th>Aksi Status Karung</th>
                                                                <th>Status Karung</th>
                                                                <th>Reproses</th>
                                                                <th>Status</th>
                                                                <th>Save</th>
                                                                <th>Reset</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body"></tbody>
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

        <div class="modal fade" id="print-main">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Laporan Rapid Test (Utama)</h5>
                        <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                            <em class="icon ni ni-cross"></em>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="form-validate is-alter">
                            <div class="form-group">
                                <label class="form-label">Cetak Laporan Rapid Test <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>{{ $dataRapidTest->pallet_code }}</span>
                                    ini?</label>
                            </div>
                            <div class="row text-right">
                                <div class="col"></div>
                                <div class="col"></div>
                                {{-- <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div> --}}
                                <div class="col">
                                    <div class="form-group mt-3 text-right">
                                        <button class="print-data-main btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
        <div class="modal fade" id="print-reproses">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Laporan Rapid Test (Reproses)</h5>
                        <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                            <em class="icon ni ni-cross"></em>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="form-validate is-alter">
                            <div class="form-group">
                                <label class="form-label">Cetak Laporan Rapid Test <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>{{ $dataRapidTest->pallet_code }}</span>
                                    ini?</label>
                            </div>
                            <div class="row text-right">
                                <div class="col"></div>
                                <div class="col"></div>
                                {{-- <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div> --}}
                                <div class="col">
                                    <div class="form-group mt-3 text-right">
                                        <button class="print-data-reproses btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
        @include('layouts.footer')
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('lib/js/rowsgroup.datatable.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        window.onload = function() {
            $(".input-scan-rapid-test").focus();
        }

        function reloadCountRapidTest(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('count-detail-rapid-test', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-detail-rapid-test').html();
                },
                success: function(data) {
                    $('.count-total-detail-rapid-test').html(data.count);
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
            var id = '{{ $dataRapidTest->id }}';
            reloadCountRapidTest(id);
            $('.action-list-select').select2({
                placeholder: 'Pilih Status',
                ajax: {
                    url: '{{ route('action-list-detail-rapid-test', ['id' => $dataRapidTest->id]) }}',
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
            var table_rapid_test = $('.table-main').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-detail-rapid-test', ['id' => $dataRapidTest->id]) }}',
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
                        data: 'label',
                        name: 'label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_sack',
                        name: 'status_sack',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'sack_status',
                        name: 'sack_status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'save',
                        name: 'save',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'reset',
                        name: 'reset',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_reprocess_rapid_test = $('.table-reprocess').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('reprocesses-detail-rapid-test', ['id' => $dataRapidTest->id]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'label',
                        name: 'label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sack_weight',
                        name: 'sack_weight',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'sack_weight_to_production',
                        name: 'sack_weight_to_production',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'sack_weight_after_reprocess',
                        name: 'sack_weight_after_reprocess',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status_sack',
                        name: 'status_sack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sack_status',
                        name: 'sack_status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reprocess',
                        name: 'reprocess',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'save',
                        name: 'save',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'reset',
                        name: 'reset',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            $(document).on('click', '.tab-main', function(e) {
                e.preventDefault();
                $('.table-main').DataTable().ajax.reload(null, false);
                $('.table-reprocess').DataTable().ajax.reload(null, false);
                reloadCountRapidTest(id);
                $('.check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-reprocess', function(e) {
                e.preventDefault();
                $('.table-main').DataTable().ajax.reload(null, false);
                $('.table-reprocess').DataTable().ajax.reload(null, false);
                reloadCountRapidTest(id);
                $('.check-all').prop('checked', false);
            });
            $('.table tbody').on('click', '.checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .checker:checked');
                let status_destroy = (all_checked.length > 0);
                $('.button-destroy-rapid-test').prop('disabled', !status_destroy);
            });
            $(document).on('click', '.check-all', function() {
                var checkAll = $('.check-all').prop('checked');
                if (checkAll) {
                    $('.checker').prop('checked', true);
                    $('.button-destroy-rapid-test').removeAttr('disabled', 'disabled');
                } else {
                    $('.checker').prop('checked', false);
                    $('.button-destroy-rapid-test').attr('disabled', 'disabled');
                }
            });
            $('.button-scan-rapid-test').on('click', function(e) {
                e.preventDefault;
                var barcode = $('.input-scan-rapid-test').val();
                var barcode_length = $('.input-scan-rapid-test').val().length;
                if (barcode != '' || barcode_length != 0) {
                    var url_barcode =
                        '{{ route('add-detail-rapid-test', ['id' => $dataRapidTest->id]) }}';
                    $.ajax({
                        url: url_barcode,
                        type: 'GET',
                        _token: token,
                        enctype: 'multipart/form-data',
                        data: {
                            barcode: barcode,
                            id: id,
                        },
                        async: true,
                        dataType: 'json',
                        beforeSend: function() {},
                        success: function(data) {
                            if (data.code == 0) {
                                $('.table-main').DataTable().ajax.reload(null, false);
                                $('.table-reprocess').DataTable().ajax.reload(null, false);
                                reloadCountRapidTest(id);
                                $('.input-scan-rapid-test').select().val('').focus();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'error',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    toast: true
                                });
                                //error.play();
                                //clearconsole();
                            } else if (data.code == 1) {
                                $('.table-main').DataTable().ajax.reload(null, false);
                                $('.table-reprocess').DataTable().ajax.reload(null, false);
                                reloadCountRapidTest(id);
                                reloadDotsNotifications();
                                $('.input-scan-rapid-test').select().val('').focus();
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
                            //clearconsole();
                        }
                    });
                }
            });
            $('.input-scan-rapid-test').on('input', function() {
                    $('.input-scan-rapid-test').focus();
                }).on('click', function() {
                    $(this).val('').select();
                    $('.input-scan-rapid-test').focus();
                }).on('keyup', function() {
                    $('.input-scan-rapid-test')[0].onpaste = e => e.preventDefault();
                    let inputStart, inputStop;
                    var lastInput;
                    let checkValidity = () => {
                        if ($('.input-scan-rapid-test').val().length < 7) {
                            $('.input-scan-rapid-test').val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('.input-scan-rapid-test').keypress(function(e) {
                        if (performance.now() - lastInput > 500) {
                            $('.input-scan-rapid-test').val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 500);
                        }
                    });
                })
                .on('keypress', function(e) {
                    e.preventDefault;
                    setTimeout(() => {
                        $('.button-scan-rapid-test').click();
                        $('.input-scan-rapid-test').val('');
                    }, 250);
                    if (e.keyCode == "13" || e.key == "13") {
                        $('.button-scan-rapid-test').click();
                    }
                });
            $(document).on('click', '.button-action-rapid-test', function(e) {
                e.preventDefault;
                var action = $('.status-action-rapid-test').val();
                var url_rapid_test = '{{ route('action-detail-rapid-test', ['id' => $dataRapidTest->id]) }}';
                $.ajax({
                    url: url_rapid_test,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        action: action,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            reloadDotsNotifications();
                            //$('.status-action-rapid-test').val(null).trigger('change');
                            $('.status-action-rapid-test').attr('disabled', 'disabled');
                            $('.reset-action-rapid-test').removeClass('d-none');
                            $('.button-action-rapid-test').addClass('d-none');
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.reset-action-rapid-test', function(e) {
                e.preventDefault;
                var url_rapid_test = '{{ route('reset-action-detail-rapid-test', ['id' => $dataRapidTest->id]) }}';
                $.ajax({
                    url: url_rapid_test,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {},
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            reloadDotsNotifications();
                            //$('.status-action-rapid-test').val(null).trigger('change');
                            $('.status-action-rapid-test').removeAttr('disabled', 'disabled');
                            $('.reset-action-rapid-test').addClass('d-none');
                            $('.button-action-rapid-test').removeClass('d-none');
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.save-detail-rapid-test', function(e) {
                e.preventDefault;
                var sid = $(this).data('id');
                var sack = parseFloat($(this).closest('tr').find('.select-status-sack').val()) || 0;
                var weight = parseFloat($(this).closest('tr').find('.input-weight-rapid-test').val()) || 0;
                var weight_to_production = parseFloat($(this).closest('tr').find('.input-weight-to-production-rapid-test').val()) || 0;
                var weight_after_reprocess = parseFloat($(this).closest('tr').find('.input-weight-after-reprocess-rapid-test').val()) || 0;
                var action = $(this).data('action');
                var url_rapid_test = '{{ route('update-detail-rapid-test', ['id' => $dataRapidTest->id, 'sid' => ':sid']) }}';
                url_rapid_test = url_rapid_test.replace(':sid', sid);
                $.ajax({
                    url: url_rapid_test,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: id,
                        sid: sid,
                        action: action,
                        sack: sack,
                        weight: weight,
                        weight_to_production: weight_to_production,
                        weight_after_reprocess: weight_after_reprocess,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            reloadDotsNotifications();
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.move-detail-rapid-test', function(e) {
                e.preventDefault;
                var sid = $(this).data('id');
                var action = $(this).data('action');
                var url_rapid_test = '{{ route('move-detail-rapid-test', ['id' => $dataRapidTest->id, 'sid' => ':sid']) }}';
                url_rapid_test = url_rapid_test.replace(':sid', sid);
                $.ajax({
                    url: url_rapid_test,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: id,
                        sid: sid,
                        action: action,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-main').DataTable().ajax.reload(null, false);
                            $('.table-reprocess').DataTable().ajax.reload(null, false);
                            reloadCountRapidTest(id);
                            reloadDotsNotifications();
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.reset-detail-rapid-test', function(e) {
                e.preventDefault;
                var sid = $(this).data('id');
                var action = $(this).data('action');
                var url_rapid_test = '{{ route('reset-detail-rapid-test', ['id' => $dataRapidTest->id, 'sid' => ':sid']) }}';
                url_rapid_test = url_rapid_test.replace(':sid', sid);
                Swal.fire({
                    title: 'Delete Row',
                    text: "You won't be able to delete this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_rapid_test,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                sid: sid,
                                action: action,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-main').DataTable().ajax.reload(null, false);
                                    $('.table-reprocess').DataTable().ajax.reload(null, false);
                                    reloadCountRapidTest(id);
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    $('.table-main').DataTable().ajax.reload(null, false);
                                    $('.table-reprocess').DataTable().ajax.reload(null, false);
                                    reloadCountRapidTest(id);
                                    reloadDotsNotifications();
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
                                //clearconsole();
                            }
                        });
                    }
                })
            });
            $(document).on('click', '.button-destroy-rapid-test', function(e) {
                e.preventDefault();
                var sample = [];
                $('.checker:checked').each(function(e) {
                    sample.push($(this).data('id'));
                });
                var url_destroy_rapid_test = "{{ route('destroy-detail-rapid-test', [':id', ':data']) }}";
                separator = '-';
                var new_rapid_test = sample.join(separator);
                url_destroy_rapid_test = url_destroy_rapid_test.replace(':id', id);
                url_destroy_rapid_test = url_destroy_rapid_test.replace(':data', new_rapid_test);
                Swal.fire({
                    title: 'Delete Row',
                    text: "You won't be able to delete this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_destroy_rapid_test,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                data: new_rapid_test,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-main').DataTable().ajax.reload(null, false);
                                    $('.table-reprocess').DataTable().ajax.reload(null, false);
                                    reloadCountRapidTest(id);
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    $('.table-main').DataTable().ajax.reload(null, false);
                                    $('.table-reprocess').DataTable().ajax.reload(null, false);
                                    reloadCountRapidTest(id);
                                    reloadDotsNotifications();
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
                                //clearconsole();
                            }
                        });
                    }
                })
            });
            $(document).on('click', '.button-finish-rapid-test', function(e) {
                e.preventDefault();
                var url_finish_rapid_test = '{{ route('finish-detail-rapid-test', ['id' => $dataRapidTest->id]) }}';
                var url_back_rapid_test = '{{ route('rapid-test') }}';
                Swal.fire({
                    title: 'Apakah Anda ingin mengakhiri Rapid Test ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Akhiri',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_finish_rapid_test,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-main').DataTable().ajax.reload(null, false);
                                    $('.table-reprocess').DataTable().ajax.reload(null, false);
                                    reloadCountRapidTest(id);
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    $('.table-main').DataTable().ajax.reload(null, false);
                                    $('.table-reprocess').DataTable().ajax.reload(null, false);
                                    reloadCountRapidTest(id);
                                    reloadDotsNotifications();
                                    location.href = url_back_rapid_test;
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
                                //clearconsole();
                            }
                        });
                    } else if (result.isDenied) {
                        reloadCountRapidTest(id);
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Data tidak diakhiri',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true
                        });
                    }
                });
            });
            $(document).on('click', '.print-data-main', function(e) {
                e.preventDefault();
                // var id = $(this).data('id');
                var url = '{{ route('rapid-report-main') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                reloadCountRapidTest(id);
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('click', '.print-data-reproses', function(e) {
                e.preventDefault();
                // var id = $(this).data('id');
                var url = '{{ route('rapid-report-reproses') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.table-main').DataTable().ajax.reload(null, false);
                $('.table-reproses').DataTable().ajax.reload(null, false);
                reloadCountRapidTest(id);
                reloadDotsNotifications();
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
