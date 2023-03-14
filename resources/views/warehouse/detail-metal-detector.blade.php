@extends('layouts.app')

@section('title-page')
    Metal Detector [ {{ $dataMetalDetector->pallet_code }} ]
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
@section('md-menu-item')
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
                                            <a href="{{ route('metal-detector') }}"><em class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Metal Detector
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
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataMetalDetector->pallet_code }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                <p class="card-text"><em class="icon ni ni-clock mr-2"></em>{{ $dataMetalDetector->shift }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 text-right">
                                                                <h5 class="card-title">Total :
                                                                    <b class="count-total-detail-metal-detector">{{ $countDataDetailMetalDetector }}</b> Karung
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
                                                                <em class="icon ni ni-user-alt mr-2"></em>{{ $dataMetalDetector->created_by }}
                                                                <br><em class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s', strtotime($dataMetalDetector->created_at)) }}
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
                                            <div class="row">
                                                <div class="col">
                                                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                                                        <div class="alert-text">
                                                            <h6>Attention</h6>
                                                            <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> Scan
                                                                <strong>Label Barcode</strong> di field input dibawah ini.</small>
                                                            <div class="row">
                                                                <div class="col-lg-10">
                                                                    <input class="input-scan-metal-detector form-control my-3" type="text">
                                                                </div>
                                                                <div class="col-lg-2 mt-2">
                                                                    <button class="button-scan-metal-detector btn btn-secondary btn-lg btn-block"><i class="ni ni-scan"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4 mt-2 mb-2 text-left">
                                                </div>
                                                <div class="col-lg-4 mt-2 mb-2 text-center">
                                                    <button class="button-finish-metal-detector btn btn-primary btn-lg btn-block"><i class="ni ni-check mr-2"></i> Selesaikan</button>
                                                </div>
                                                <div class="col-lg-4 mt-2 mb-2 text-right">
                                                    <button class="button-destroy-metal-detector btn btn-danger btn-lg btn-block" disabled><i class="ni ni-trash mr-2"></i> Hapus Karung</button>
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
                                                            <th>Label</th>
                                                            <th>Status Karung (Kg)</th>
                                                            <th>Status Sample (Kg)</th>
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
        @include('layouts.footer')
    </div>

    <div class="modal fade" id="print-perpallet">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Metal Detector</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Laporan Pallet <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>{{ $dataMetalDetector->pallet_code }}</span>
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
                                    <button class="button-print-metal-detector btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
            $(".input-scan-metal-detector").focus();
        }

        function reloadCountMetalDetector(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('count-detail-metal-detector', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-detail-metal-detector').html();
                },
                success: function(data) {
                    $('.count-total-detail-metal-detector').html(data.count);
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
            var id = '{{ $dataMetalDetector->id }}';
            reloadCountMetalDetector(id);
            var table_metal_detector = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-detail-metal-detector', ['id' => $dataMetalDetector->id]) }}',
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
                        name: 'plug_sample_details.label_sample',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_sack',
                        name: 'status_sack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_sample',
                        name: 'status_sample',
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
            $('.table tbody').on('click', '.checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .checker:checked');
                let status_destroy = (all_checked.length > 0);
                $('.button-destroy-metal-detector').prop('disabled', !status_destroy);
            });
            $(document).on('click', '.check-all', function() {
                var checkAll = $('.check-all').prop('checked');
                if (checkAll) {
                    $('.checker').prop('checked', true);
                    $('.button-destroy-metal-detector').removeAttr('disabled', 'disabled');
                } else {
                    $('.checker').prop('checked', false);
                    $('.button-destroy-metal-detector').attr('disabled', 'disabled');
                }
            });
            $('.button-scan-metal-detector').on('click', function(e) {
                e.preventDefault;
                var barcode = $('.input-scan-metal-detector').val();
                var barcode_length = $('.input-scan-metal-detector').val().length;
                if (barcode != '' || barcode_length != 0) {
                    var url_barcode =
                        '{{ route('add-detail-metal-detector', ['id' => $dataMetalDetector->id]) }}';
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
                                reloadCountMetalDetector(id);
                                $('.input-scan-metal-detector').select().val('').focus();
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
                                reloadCountMetalDetector(id);
                                $('.input-scan-metal-detector').select().val('').focus();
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
            $('.input-scan-metal-detector').on('input', function() {
                    $('.input-scan-metal-detector').focus();
                }).on('click', function() {
                    $(this).val('').select();
                    $('.input-scan-metal-detector').focus();
                }).on('keyup', function() {
                    $('.input-scan-metal-detector')[0].onpaste = e => e.preventDefault();
                    let inputStart, inputStop;
                    var lastInput;
                    let checkValidity = () => {
                        if ($('.input-scan-metal-detector').val().length < 7) {
                            $('.input-scan-metal-detector').val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('.input-scan-metal-detector').keypress(function(e) {
                        if (performance.now() - lastInput > 500) {
                            $('.input-scan-metal-detector').val('');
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
                        $('.button-scan-metal-detector').click();
                        $('.input-scan-metal-detector').val('');
                    }, 250);
                    if (e.keyCode == "13" || e.key == "13") {
                        $('.button-scan-metal-detector').click();
                    }
                });
            $(document).on('click', '.save-detail-metal-detector', function(e) {
                e.preventDefault;
                var sid = $(this).data('id');
                var sack = parseFloat($(this).closest('tr').find('.select-status-sack').val()) || 0;
                var sample = parseFloat($(this).closest('tr').find('.select-status-sample').val()) || 0;
                var url_metal_detector = '{{ route('update-detail-metal-detector', ['id' => $dataMetalDetector->id, 'sid' => ':sid']) }}';
                url_metal_detector = url_metal_detector.replace(':sid', sid);
                $.ajax({
                    url: url_metal_detector,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        sack: sack,
                        sample: sample,
                        id: id,
                        sid: sid,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountMetalDetector(id);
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
                            reloadCountMetalDetector(id);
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
            $(document).on('click', '.reset-detail-metal-detector', function(e) {
                e.preventDefault;
                var sid = $(this).data('id');
                var url_metal_detector = '{{ route('reset-detail-metal-detector', ['id' => $dataMetalDetector->id, 'sid' => ':sid']) }}';
                url_metal_detector = url_metal_detector.replace(':sid', sid);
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
                            url: url_metal_detector,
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
                                    reloadCountMetalDetector(id);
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
                                    reloadCountMetalDetector(id);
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
            $(document).on('click', '.button-destroy-metal-detector', function(e) {
                e.preventDefault();
                var sample = [];
                $('.checker:checked').each(function(e) {
                    sample.push($(this).data('id'));
                });
                var url_destroy_metal_detector = "{{ route('destroy-detail-metal-detector', [':id', ':data']) }}";
                separator = '-';
                var new_metal_detector = sample.join(separator);
                url_destroy_metal_detector = url_destroy_metal_detector.replace(':id', id);
                url_destroy_metal_detector = url_destroy_metal_detector.replace(':data', new_metal_detector);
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
                            url: url_destroy_metal_detector,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                data: new_metal_detector,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountMetalDetector(id);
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
                                    reloadCountMetalDetector(id);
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
            $(document).on('click', '.button-finish-metal-detector', function(e) {
                e.preventDefault();
                var url_finish_metal_detector = '{{ route('finish-detail-metal-detector', ['id' => $dataMetalDetector->id]) }}';
                var url_back_metal_detector = '{{ route('metal-detector') }}';
                Swal.fire({
                    title: 'Apakah Anda ingin mengakhiri Metal Detector ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Akhiri',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_finish_metal_detector,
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
                                    reloadCountMetalDetector(id);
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
                                    reloadCountMetalDetector(id);
                                    reloadDotsNotifications();
                                    location.href = url_back_metal_detector;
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
                        reloadCountMetalDetector(id);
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
            $(document).on('click', '.button-print-metal-detector', function(e) {
                e.preventDefault();
                var url = '{{ route('metal-detector-report') }}?id=:id';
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
        });
    </script>
@endsection
