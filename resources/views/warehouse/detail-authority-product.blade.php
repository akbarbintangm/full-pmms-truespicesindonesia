@extends('layouts.app')

@section('title-page')
    OKKPD [{{ date('d-m-Y', strtotime($dataAuthorityProduct->date_authority_product)) }}]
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
@section('ap-menu-item')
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
                                            <a href="{{ route('authority-product') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a> Detail OKKPD
                                        </h3>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"
                                                href="#"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown" href="#"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="btn btn-secondary text-white"
                                                                data-target="#print-okkpd" data-toggle="modal"><em
                                                                    class="icon ni ni-printer mr-2">
                                                                </em>Export</a>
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
                                                    <div
                                                        class="card-header border-bottom text-primary font-weight-bold bg-white">
                                                        <em
                                                            class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y', strtotime($dataAuthorityProduct->date_authority_product)) }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="my-3">
                                                            <div class="row g-4">
                                                                {{-- <div class="col-sm-6">
                                                                    <div class="nk-order-ovwg-data buy border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-pallet">0</b>
                                                                            <small class="currenct currency-usd">Pallet</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-layer-fill"></em>
                                                                            Total Pallet</div>
                                                                    </div>
                                                                </div> --}}
                                                                <div class="col-sm-6">
                                                                    <div
                                                                        class="nk-order-ovwg-data sell border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-sack">0</b>
                                                                            <small
                                                                                class="currenct currency-usd">Karung</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-stack-overflow"></em>
                                                                            Total Karung</div>
                                                                    </div>
                                                                </div>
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
                                                                <em
                                                                    class="icon ni ni-user-alt mr-2"></em>{{ $dataAuthorityProduct->created_by }}
                                                                <br><em
                                                                    class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s', strtotime($dataAuthorityProduct->created_at)) }}
                                                                WIB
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
                                            <div class="alert alert-pro alert-danger mb-3" role="alert">
                                                <div class="alert-text">
                                                    <h6>Attention</h6>
                                                    <small class="text-secondary"><em
                                                            class="icon ni ni-bullet-fill mr-1"></em> Scan <strong>Pallet
                                                            Barcode</strong> di field input dibawah ini.</small>
                                                    <div class="row">
                                                        <div class="col-lg-10">
                                                            <input class="input-scan-authority-product form-control my-3"
                                                                type="text">
                                                        </div>
                                                        <div class="col-lg-2 mt-2">
                                                            <button
                                                                class="button-scan-authority-product btn btn-secondary btn-lg btn-block px-4"><i
                                                                    class="ni ni-scan"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4 mt-2 mb-2 text-left">
                                                    <div class="row">
                                                        <div class="col-lg-9">
                                                            <select
                                                                class="form-control racking-select form-control-lg rounded"
                                                                data-search="on" style="cursor: pointer;"></select>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <button aria-expanded="false"
                                                                class="button-racking-authority-product btn btn-lg btn-outline-secondary btn-block"
                                                                type="button"><em class="ni ni-check"></em></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 mt-2 mb-2 text-left">
                                                    <div class="input-group form-control-select">
                                                        @if (empty($dataDetailAuthorityProduct))
                                                            <select
                                                                class="form-control select-status-authority-product form-control-lg rounded"
                                                                data-search="on" style="cursor: pointer;">
                                                                <option disabled="disabled" selected="selected"
                                                                    value="default_option">- Pilih Status -</option>
                                                                <option value="10">Belum Diproses</option>
                                                                <option value="0">Tidak Lolos</option>
                                                                <option value="1">Lolos</option>
                                                            </select>
                                                            <div class="input-group-append">
                                                                <button aria-expanded="false"
                                                                    class="button-save-status-authority-product btn btn-lg btn-outline-secondary px-4"
                                                                    type="button"><em class="ni ni-check"></em></button>
                                                            </div>
                                                        @elseif ($dataDetailAuthorityProduct->status_sack == null || $dataDetailAuthorityProduct->status_sack == '')
                                                            <select
                                                                class="form-control select-status-authority-product form-control-lg rounded"
                                                                data-search="on" style="cursor: pointer;">
                                                                <option disabled="disabled" selected="selected"
                                                                    value="default_option">- Pilih Status -</option>
                                                                <option value="10">Belum Diproses</option>
                                                                <option value="0">Tidak Lolos</option>
                                                                <option value="1">Lolos</option>
                                                            </select>
                                                            <div class="input-group-append">
                                                                <button aria-expanded="false"
                                                                    class="button-save-status-authority-product btn btn-lg btn-outline-secondary px-4"
                                                                    type="button"><em class="ni ni-check"></em></button>
                                                            </div>
                                                        @else
                                                            <select
                                                                class="form-control select-status-authority-product form-control-lg rounded"
                                                                data-search="on" disabled style="cursor: pointer;">
                                                                @if ($dataDetailAuthorityProduct->status_sack == 1)
                                                                    <option>Lolos</option>
                                                                @elseif($dataDetailAuthorityProduct->status_sack == 0)
                                                                    <option>Tidak Lolos</option>
                                                                @else
                                                                    <option>Draft</option>
                                                                @endif
                                                            </select>
                                                            <div class="input-group-append">
                                                                <button aria-expanded="false"
                                                                    class="button-undo-status-authority-product btn btn-lg btn-outline-secondary px-4"
                                                                    type="button"><em class="ni ni-undo"></em></button>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 mt-2 mb-2 text-center">
                                                    <button
                                                        class="button-finish-authority-product btn btn-primary btn-lg btn-block"><i
                                                            class="ni ni-check mr-2"></i> Selesaikan</button>
                                                </div>
                                                <div class="col-lg-3 mt-2 mb-2 text-right">
                                                    <button
                                                        class="button-destroy-authority-product btn btn-danger btn-lg btn-block"
                                                        disabled><i class="ni ni-trash mr-2"></i> Hapus Pallet</button>
                                                </div>
                                            </div>
                                            <div class="table-responsive-xl">
                                                <table class="w-100 table">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <div
                                                                    class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off"
                                                                        class="custom-control-input check-all form-control"
                                                                        id="check-all" type="checkbox">
                                                                    <label class="custom-control-label"
                                                                        for="check-all"></label>
                                                                </div>
                                                            </th>
                                                            <th>Pallet</th>
                                                            <th>Label</th>
                                                            <th>Berat (Kg)</th>
                                                            <th>Status Karung</th>
                                                            <th>Status</th>
                                                            <th>Status Kembali</th>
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
        @include('layouts.footer')
    </div>
    <div class="modal fade" id="print-okkpd">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan OKKPD</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Laporan OKKPD <span
                                    class="badge badge-dim bg-transparent p-1"><em
                                        class="icon ni ni-calendar mr-1"></em>{{ date('l, d F Y', strtotime($dataAuthorityProduct->date_authority_product)) }}</span>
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
                                    <button class="button-print-authority-product btn btn-lg btn-success"
                                        type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
    <script src="{{ asset('lib/js/rowsgroup.datatable.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        window.onload = function() {
            $(".input-scan-authority-product").focus();
        }

        function reloadCountPallet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('count-pallet-detail-authority-product', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            /* $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-pallet').html();
                },
                success: function(data) {
                    $('.total-pallet').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            }); */
            return data;
        }

        function reloadCountSack(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('count-sack-detail-authority-product', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-sack').html();
                },
                success: function(data) {
                    $('.total-sack').html(data.count);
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
            var id = '{{ $dataAuthorityProduct->id }}';
            reloadCountPallet(id);
            reloadCountSack(id);
            $('.racking-select').select2({
                placeholder: 'Pilih Data Racking dan Pallet',
                ajax: {
                    url: '{{ route('get-racking-detail-authority-product', ['id' => $dataAuthorityProduct->id]) }}',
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
            var table_authority_product = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-detail-authority-product', ['id' => $dataAuthorityProduct->id]) }}',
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
                        data: 'pallet',
                        name: 'pallet_productions.pallet_code',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'plug_sample_details.label_sample',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'weight',
                        name: 'weight',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status_sack',
                        name: 'status_sack',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_move',
                        name: 'status_move',
                        orderable: false,
                        searchable: false
                    }
                ],
                rowsGroup: [0]
            });
            $('.table tbody').on('click', '.checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .checker:checked');
                let status_destroy = (all_checked.length > 0);
                $('.button-destroy-authority-product').prop('disabled', !status_destroy);
            });
            $(document).on('click', '.check-all', function() {
                var checkAll = $('.check-all').prop('checked');
                if (checkAll) {
                    $('.checker').prop('checked', true);
                    $('.button-destroy-authority-product').removeAttr('disabled', 'disabled');
                } else {
                    $('.checker').prop('checked', false);
                    $('.button-destroy-authority-product').attr('disabled', 'disabled');
                }
            });
            $('.button-scan-authority-product').on('click', function(e) {
                e.preventDefault;
                var barcode = $('.input-scan-authority-product').val();
                var barcode_length = $('.input-scan-authority-product').val().length;
                if (barcode != '' || barcode_length != 0) {
                    var url_barcode =
                        '{{ route('add-detail-authority-product', ['id' => $dataAuthorityProduct->id]) }}';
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
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountPallet(id);
                                reloadCountSack(id);
                                $('.input-scan-authority-product').select().val('').focus();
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
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountPallet(id);
                                reloadCountSack(id);
                                $('.input-scan-authority-product').select().val('').focus();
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
            });
            $('.input-scan-authority-product').on('input', function() {
                $('.input-scan-authority-product').focus();
            }).on('click', function() {
                $(this).val('').select();
                $('.input-scan-authority-product').focus();
            }).on('keyup', function() {
                $('.input-scan-authority-product')[0].onpaste = e => e.preventDefault();
                let inputStart, inputStop;
                var lastInput;
                let checkValidity = () => {
                    if ($('.input-scan-authority-product').val().length < 7) {
                        $('.input-scan-authority-product').val('');
                    } else {}
                    timeout = false;
                }
                let
                    timeout = false;
                $('.input-scan-authority-product').keypress(function(e) {
                    if (performance.now() - lastInput > 500) {
                        $('.input-scan-authority-product').val('');
                    }
                    lastInput = performance.now();
                    if (!timeout) {
                        timeout = setTimeout(checkValidity, 500);
                    }
                });
            }).on('keypress', function(e) {
                e.preventDefault;
                setTimeout(() => {
                    $('.button-scan-authority-product').click();
                    $('.input-scan-authority-product').val('');
                }, 250);
                if (e.keyCode == "13" || e.key == "13") {
                    $('.button-scan-authority-product').click();
                }
            });
            $(document).on('click', '.button-save-status-authority-product', function(e) {
                e.preventDefault();
                var status_sack = $('.select-status-authority-product').val();
                var url =
                    '{{ route('update-detail-authority-product', ['id' => $dataAuthorityProduct->id]) }}';
                Swal.fire({
                    title: 'Update Status',
                    text: "Apakah Anda yakin untuk mengubah status OKKPD ini??",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                status_sack: status_sack,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
                                    reloadDotsNotifications();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    $('.select-status-authority-product').attr(
                                        'disabled', 'disabled');
                                    $('.button-save-status-authority-product')
                                        .removeClass(
                                            'button-save-status-authority-product')
                                        .addClass(
                                            'button-undo-status-authority-product')
                                        .html('<em class="ni ni-undo"></em>');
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
            $(document).on('click', '.button-undo-status-authority-product', function(e) {
                e.preventDefault();
                $('.select-status-authority-product').removeAttr('disabled', 'disabled').html(
                    '<option disabled="disabled" selected="selected" value="default_option">- Pilih Status -</option><option value="0">Tidak Lolos</option><option value="1">Lolos</option>'
                );
                $('.button-undo-status-authority-product').removeClass(
                    'button-undo-status-authority-product').addClass(
                    'button-save-status-authority-product').html('<em class="ni ni-check"></em>');
            });
            $(document).on('click', '.button-racking-authority-product', function(e) {
                e.preventDefault();
                var racking_from = $('.racking-select').val();
                var pallet = [];
                var racking = [];
                $('.checker:checked').each(function(e) {
                    pallet.push($(this).data('id'));
                    racking.push($(this).data('rack'));
                });
                var url_move_authority_product =
                    "{{ route('save-racking-detail-authority-product', [':id', ':pid', ':rid']) }}";
                separator = '-';
                var new_pallet = pallet.join(separator);
                var new_racking = racking.join(separator);
                url_move_authority_product = url_move_authority_product.replace(':id', id);
                url_move_authority_product = url_move_authority_product.replace(':pid', new_pallet);
                url_move_authority_product = url_move_authority_product.replace(':rid', new_racking);
                Swal.fire({
                    title: 'Move Racking',
                    text: "Apakah Anda yakin untuk memindah Pallet ini ke Racking yang sudah dipilih?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_move_authority_product,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                data_pallet: new_pallet,
                                data_racking: new_racking,
                                racking: racking_from,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
                                    reloadDotsNotifications();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    $('.racking-select').val(null).trigger("change");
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
            $(document).on('click', '.button-destroy-authority-product', function(e) {
                e.preventDefault();
                var pallet = [];
                var racking = [];
                $('.checker:checked').each(function(e) {
                    pallet.push($(this).data('id'));
                    racking.push($(this).data('rack'));
                });
                var url_destroy_authority_product =
                    "{{ route('destroy-detail-authority-product', [':id', ':pid', ':rid']) }}";
                separator = '-';
                var new_pallet = pallet.join(separator);
                var new_racking = racking.join(separator);
                url_destroy_authority_product = url_destroy_authority_product.replace(':id', id);
                url_destroy_authority_product = url_destroy_authority_product.replace(':pid', new_pallet);
                url_destroy_authority_product = url_destroy_authority_product.replace(':rid', new_racking);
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
                            url: url_destroy_authority_product,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                data_pallet: new_pallet,
                                data_racking: new_racking,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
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
            $(document).on('click', '.button-finish-authority-product', function(e) {
                e.preventDefault();
                var url_finish_authority_product =
                    '{{ route('finish-detail-authority-product', ['id' => $dataAuthorityProduct->id]) }}';
                var url_back_authority_product = '{{ route('authority-product') }}';
                Swal.fire({
                    title: 'Apakah Anda ingin mengakhiri OKKPD ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Akhiri',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_finish_authority_product,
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountPallet(id);
                                    reloadCountSack(id);
                                    reloadDotsNotifications();
                                    location.href = url_back_authority_product;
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
                        reloadCountPallet(id);
                        reloadCountSack(id);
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
            $(document).on('click', '.button-print-authority-product', function(e) {
                e.preventDefault();
                var url = '{{ route('authority-product-report') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.table').DataTable().ajax.reload(null, false);
                reloadCountPallet(id);
                reloadCountSack(id);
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
