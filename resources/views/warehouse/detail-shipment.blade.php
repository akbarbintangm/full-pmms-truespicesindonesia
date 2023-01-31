@extends('layouts.app')

@section('title-page')
    Detail Shipment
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
@section('sp-menu-item')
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
                                            <a href="{{ route('shipment') }}"><em class="icon ni ni-chevron-left-c mr-3"></em></a> Detail Shipment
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
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="btn btn-secondary text-white" data-target="#print-perpallet" data-toggle="modal"><em class="icon ni ni-printer mr-2">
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
                                                    <div class="card-header border-bottom text-primary font-weight-bold bg-white">
                                                        <div class="row">
                                                            <div class="col-lg">
                                                                <em class="icon ni ni-calendar mr-1"></em>{{ date('l, d F Y') }}

                                                            </div>
                                                            <div class="col-lg text-right">
                                                                <em class="ni ni-hash mr-1"></em>Reff.01/23/12
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">

                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                <h5 class="card-title"><em class="ni ni-file-check mr-1"></em>SR01/23/12</h5>
                                                            </div>

                                                        </div>
                                                        <div class="col-lg mt-2">
                                                            <div class="owl-carousel owl-theme" id="owl-goods">
                                                                <div class="item">
                                                                    <div class="img-box">
                                                                        <div class="card card-bordered h-100">
                                                                            <div class="card-inner">
                                                                                <div class="card-title-group g-2">
                                                                                    <div class="card-title card-title-sm">
                                                                                        <h3>MCF 1</h3>
                                                                                        <div class="row">
                                                                                            <span class="ml-3">
                                                                                                <h6><em class="icon ni ni-bag mr-1"></em>
                                                                                                    30 Karung
                                                                                                </h6>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="item">
                                                                    <div class="img-box">
                                                                        <div class="card card-bordered h-100">
                                                                            <div class="card-inner">
                                                                                <div class="card-title-group g-2">
                                                                                    <div class="card-title card-title-sm">
                                                                                        <h3>MCF 2</h3>
                                                                                        <div class="row">
                                                                                            <span class="ml-3">
                                                                                                <h6><em class="icon ni ni-bag mr-1"></em>
                                                                                                    30 Karung
                                                                                                </h6>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="item">
                                                                    <div class="img-box">
                                                                        <div class="card card-bordered h-100">
                                                                            <div class="card-inner">
                                                                                <div class="card-title-group g-2">
                                                                                    <div class="card-title card-title-sm">
                                                                                        <h3>MCF 3</h3>
                                                                                        <div class="row">
                                                                                            <span class="ml-3">
                                                                                                <h6><em class="icon ni ni-bag mr-1"></em>
                                                                                                    30 Karung
                                                                                                </h6>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="item">
                                                                    <div class="img-box">
                                                                        <div class="card card-bordered h-100">
                                                                            <div class="card-inner">
                                                                                <div class="card-title-group g-2">
                                                                                    <div class="card-title card-title-sm">
                                                                                        <h3>MCF 4</h3>
                                                                                        <div class="row">
                                                                                            <span class="ml-3">
                                                                                                <h6><em class="icon ni ni-bag mr-1"></em>
                                                                                                    30 Karung
                                                                                                </h6>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="item">
                                                                    <div class="img-box">
                                                                        <div class="card card-bordered h-100">
                                                                            <div class="card-inner">
                                                                                <div class="card-title-group g-2">
                                                                                    <div class="card-title card-title-sm">
                                                                                        <h3>MCF 5</h3>
                                                                                        <div class="row">
                                                                                            <span class="ml-3">
                                                                                                <h6><em class="icon ni ni-bag mr-1"></em>
                                                                                                    30 Karung
                                                                                                </h6>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="item">
                                                                    <div class="img-box">
                                                                        <div class="card card-bordered h-100">
                                                                            <div class="card-inner">
                                                                                <div class="card-title-group g-2">
                                                                                    <div class="card-title card-title-sm">
                                                                                        <h3>MCF 6</h3>
                                                                                        <div class="row">
                                                                                            <span class="ml-3">
                                                                                                <h6><em class="icon ni ni-bag mr-1"></em>
                                                                                                    30 Karung
                                                                                                </h6>
                                                                                            </span>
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
                                                <div class="card-footer border-top text-muted">
                                                    <div class="row">
                                                        <div class="col-xl-4">
                                                        </div>
                                                        <div class="col-xl-8">
                                                            <p class="card-text my-1 text-right">
                                                                <em class="icon ni ni-user-alt mr-2"></em>Administrator
                                                                <br><em class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s') }} WIB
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
                                                    <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> Scan <strong>Pallet Barcode</strong> di field input dibawah ini.</small>
                                                    <div class="row">
                                                        <div class="col-lg-10">
                                                            <input class="input-scan-racking form-control my-3" type="text">
                                                        </div>
                                                        <div class="col-lg-2 mt-2">
                                                            <button class="button-scan-racking btn btn-secondary btn-lg btn-block"><i class="ni ni-scan"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="table-responsive-xl">
                                                <table class="w-100 table">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                    <label class="custom-control-label" for="check-all"></label>
                                                                </div>
                                                            </th>
                                                            <th>Pallet</th>
                                                            <th>Label</th>
                                                            <th>Berat (Kg)</th>
                                                            <th>Status</th>
                                                            <th>Reset</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-body">
                                                        <tr>
                                                            <td>
                                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                    <label class="custom-control-label" for="check-all"></label>
                                                                </div>
                                                            </td>
                                                            <td><span class="badge badge-secondary text-secondary badge-md bg-transparent"><em class="ni ni-layer-fill mr-1"></em>P/105</span></td>
                                                            <td>Y.MCF.HDR.0110/260922/Ei.2/001</td>
                                                            <td>15 Kg</td>

                                                            <td><span class="badge badge-secondary">Shipment</span></td>

                                                            <td><button class="btn btn-danger"><em class="ni ni-undo"></em></button></td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                    <label class="custom-control-label" for="check-all"></label>
                                                                </div>
                                                            </td>
                                                            <td><span class="badge badge-secondary text-secondary badge-md bg-transparent"><em class="ni ni-layer-fill mr-1"></em>P/105</span></td>
                                                            <td>Y.MCF.HDR.0110/260922/Ei.2/002</td>
                                                            <td>10 Kg</td>

                                                            <td><span class="badge badge-secondary">Shipment</span></td>

                                                            <td><button class="btn btn-danger"><em class="ni ni-undo"></em></button></td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                    <label class="custom-control-label" for="check-all"></label>
                                                                </div>
                                                            </td>
                                                            <td><span class="badge badge-secondary text-secondary badge-md bg-transparent"><em class="ni ni-layer-fill mr-1"></em>P/105</span></td>
                                                            <td>Y.MCF.HDR.0110/260922/Ei.2/003</td>
                                                            <td>11 Kg</td>

                                                            <td><span class="badge badge-secondary">Shipment</span></td>

                                                            <td><button class="btn btn-danger"><em class="ni ni-undo"></em></button></td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                    <label class="custom-control-label" for="check-all"></label>
                                                                </div>
                                                            </td>
                                                            <td><span class="badge badge-secondary text-secondary badge-md bg-transparent"><em class="ni ni-layer-fill mr-1"></em>P/106</span></td>
                                                            <td>Y.MCF.HDR.0110/260922/Ei.2/004</td>
                                                            <td>12 Kg</td>
                                                            <td><span class="badge badge-secondary">Shipment</span></td>

                                                            <td><button class="btn btn-danger"><em class="ni ni-undo"></em></button></td>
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
        </div>
        @include('layouts.footer')
    </div>
    <div class="modal fade" id="print-perpallet">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Racking</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Laporan Racking <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>[ IA-1 - P/105 ]</span>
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
                                    <button class="button-print-racking btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        window.onload = function() {
            $(".input-scan-racking").focus();
        }

        function reloadCountRacking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('count-detail-racking', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-detail-racking').html();
                },
                success: function(data) {
                    $('.count-total-detail-racking').html(data.count);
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
            var table_racking = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '',
                headers: {
                    'CSRFToken': token
                },
                // 
                rowGroup: [
                    0,
                    1,
                    4,
                    5,
                    6
                ]
            });
            $('.table tbody').on('click', '.checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .checker:checked');
                let status_destroy = (all_checked.length > 0);
                $('.button-destroy-racking').prop('disabled', !status_destroy);
            });
            $(document).on('click', '.check-all', function() {
                var checkAll = $('.check-all').prop('checked');
                if (checkAll) {
                    $('.checker').prop('checked', true);
                    $('.button-destroy-racking').removeAttr('disabled', 'disabled');
                } else {
                    $('.checker').prop('checked', false);
                    $('.button-destroy-racking').attr('disabled', 'disabled');
                }
            });
            $('.button-scan-racking').on('click', function(e) {
                e.preventDefault;
                var barcode = $('.input-scan-racking').val();
                var barcode_length = $('.input-scan-racking').val().length;
                if (barcode != '' || barcode_length != 0) {
                    var url_barcode =
                        '';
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
                                reloadCountRacking(id);
                                $('.input-scan-racking').select().val('').focus();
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
                                reloadCountRacking(id);
                                $('.input-scan-racking').select().val('').focus();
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
            $('.input-scan-racking').on('input', function() {
                $('.input-scan-racking').focus();
            }).on('click', function() {
                $(this).val('').select();
                $('.input-scan-racking').focus();
            }).on('keyup', function() {
                $('.input-scan-racking')[0].onpaste = e => e.preventDefault();
                let inputStart, inputStop;
                var lastInput;
                let checkValidity = () => {
                    if ($('.input-scan-racking').val().length < 7) {
                        $('.input-scan-racking').val('');
                    } else {}
                    timeout = false;
                }
                let
                    timeout = false;
                $('.input-scan-racking').keypress(function(e) {
                    if (performance.now() - lastInput > 500) {
                        $('.input-scan-racking').val('');
                    }
                    lastInput = performance.now();
                    if (!timeout) {
                        timeout = setTimeout(checkValidity, 500);
                    }
                });
            }).on('keypress', function(e) {
                e.preventDefault;
                setTimeout(() => {
                    $('.button-scan-racking').click();
                    $('.input-scan-racking').val('');
                }, 250);
                if (e.keyCode == "13" || e.key == "13") {
                    $('.button-scan-racking').click();
                }
            });
            $(document).on('click', '.save-detail-racking', function(e) {
                e.preventDefault;
                var sid = $(this).data('id');
                var pallet = parseFloat($(this).closest('tr').find('.pallet-select').val());
                var url_racking = '';
                url_racking = url_racking.replace(':sid', sid);
                $.ajax({
                    url: url_racking,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: id,
                        sid: sid,
                        pallet: pallet,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountRacking(id);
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
                            reloadCountRacking(id);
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
            $(document).on('click', '.reset-detail-racking', function(e) {
                e.preventDefault;
                var sid = $(this).data('id');
                var url_racking = '';
                url_racking = url_racking.replace(':sid', sid);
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
                            url: url_racking,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                sid: sid,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountRacking(id);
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
                                    reloadCountRacking(id);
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
            $(document).on('click', '.button-destroy-racking', function(e) {
                e.preventDefault();
                var sample = [];
                $('.checker:checked').each(function(e) {
                    sample.push($(this).data('id'));
                });
                var url_destroy_racking = "";
                separator = '-';
                var new_racking = sample.join(separator);
                url_destroy_racking = url_destroy_racking.replace(':id', id);
                url_destroy_racking = url_destroy_racking.replace(':data', new_racking);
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
                            url: url_destroy_racking,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                data: new_racking,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountRacking(id);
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
                                    reloadCountRacking(id);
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
            $(document).on('click', '.button-finish-racking', function(e) {
                e.preventDefault();
                var url_finish_racking = '';
                var url_back_racking = '';
                Swal.fire({
                    title: 'Apakah Anda ingin mengakhiri Rapid Test ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Akhiri',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_finish_racking,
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
                                    reloadCountRacking(id);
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
                                    reloadCountRacking(id);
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
            $(document).on('click', '.button-print-racking', function(e) {
                e.preventDefault();
                var url = '{{ route('racking-report') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.table').DataTable().ajax.reload(null, false);
                reloadCountMetalDetector(id);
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
            var Lowl = $("#owl-goods");
            Lowl.owlCarousel({
                items: 3, //10 items above 1000px browser width
                itemsDesktop: [1000, 2], //5 items between 1000px and 901px
                itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
                itemsTablet: [600, 2], //2 items between 600 and 0;
                //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
                dots: true,
                stagePadding: Number, //stagePadding: 50,
                loop: false,
                margin: 30,
                pagination: true,
                margin: 15,
                nav: true,
                navText: [
                    '<div class="customNavigation prev_next"><a class="prev text-left float-left"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></a></div>',
                    '<div class="customNavigation prev_next"><a class="next text-right float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"> <polyline points="9 18 15 12 9 6"></polyline> </svg> </a></div>'
                ],
            });
        });
    </script>
@endsection
