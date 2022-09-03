@extends('layouts.app')

@section('title-page')
    Pre-Cracking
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
    active current-page
@endsection
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
@endsection
@section('pre-cracking-data-menu-item')
    has-sub active current-page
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
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('detail-transfer-produksi', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label]) }}">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Pre-Cracking
                                        </h3>
                                    </div>{{-- .nk-block-head-content --}}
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
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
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
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <!-- With Footer Header -->
                                                <div class="card card-bordered">
                                                    <div class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataPreCracking->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataPreCracking->kode_bahan_baku }} - {{ $dataPreCracking->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em class="icon ni ni-user-alt mr-2"></em>{{ $dataPreCracking->kode_supplier }} -
                                                                    {{ $dataPreCracking->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">
                                                                        @if (empty($countTotalPreCracking))
                                                                            0
                                                                        @else
                                                                            {{ $countTotalPreCracking }}
                                                                        @endif
                                                                    </b>
                                                                    Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-sm-6">
                                                                    <div class="nk-order-ovwg-data buy border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-bersih">
                                                                                @if (empty($countTotalNetWeight))
                                                                                    0
                                                                                @else
                                                                                    {{ $countTotalNetWeight }}
                                                                                @endif
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-arrow-down-left"></em>
                                                                            Total Berat Bersih
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="nk-order-ovwg-data sell border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-kusam">
                                                                                @if (empty($countTotalGrossWeight))
                                                                                    0
                                                                                @else
                                                                                    {{ $countTotalGrossWeight }}
                                                                                @endif
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-arrow-up-left"></em>Total Berat Kusam</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- .col -->
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <p class="form-label"><span><em class="icon ni ni-info mr-2" data-toggle="tooltip"
                                                                            title="Berat Sak (Kg)"></em></span>{{ $countTotalSackWeight->berat_sak }} Kg</p>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em class="icon ni ni-user-alt mr-2"></em>{{ $dataPreCracking->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataPreCracking->created_at)) }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <p class="form-label text-danger blink">
                                                    <span class="iconify mr-1" data-icon="clarity:warning-standard-solid" data-width="20"></span>
                                                    Klik disini, untuk memulai scan label!
                                                </p>
                                                <div class="row">
                                                    <div class="form-group col-10">
                                                        <input type="text" name="searchbarcode" id="searchbarcode" class="searchbarcode form-control form-control-xl form-control-outlined outlined"
                                                            placeholder="Klik disini, untuk melakukan scan label" autocomplete="off">
                                                    </div>
                                                    <button type="button" class="save-all-row btn btn-primary mb-4 col-2" style="font-size: 1.2em">
                                                        <em class="icon ni ni-chevron-right-fill-c"></em>
                                                        <span>Simpan</span>
                                                    </button>
                                                </div>
                                                <div class="table-responsive-xl">
                                                    <table class="{{-- datatable-init --}} table w-100">
                                                        <thead>
                                                            <tr>
                                                                <th>No. Sak</th>
                                                                <th>Barcode</th>
                                                                <th>Berat Netto (Kg)</th>
                                                                <th>Berat Kusam (Kg)</th>
                                                                <th>Berat Tidak Kusam (Kg)</th>
                                                                <th>Susut (Kg)</th>
                                                                <th>Status</th>
                                                                <th>Print</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body"></tbody>
                                                    </table>
                                                </div>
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript">
        window.onload = function() {
            document.getElementById("searchbarcode").focus();
        }

        function reloadCountPreCracking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label]) }}',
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

        function reloadNetWeightPreCracking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('net-weight-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-bersih').html();
                },
                success: function(data) {
                    $('.total-bersih').html(data.net_weights);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadGrossWeightPreCracking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('gross-weight-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-kusam').html();
                },
                success: function(data) {
                    $('.total-kusam').html(data.gross_weights);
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
            var popupWindow = null;
            var keyEvent = $.Event("keydown");
            keyEvent.which = 13;
            keyEvent.keyCode = 13;
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [
                    // {data: 'id', name: 'pre_crackings.id', orderable:true, searchable:false},
                    {
                        data: 'no_bagian',
                        name: 'pre_crackings.no_bagian',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label_barcode',
                        name: 'label_details.label_detail',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_pre_crack',
                        name: 'pre_crackings.berat_netto_pre_crack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_kusam',
                        name: 'pre_crackings.berat_kusam',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_tidak_kusam',
                        name: 'pre_crackings.berat_tidak_kusam',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut_pre_crack',
                        name: 'pre_crackings.susut_pre_crack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'pre_crackings.status',
                        orderable: true,
                        searchable: true
                    },
                    // {data: 'keterangan', name: 'created_by', orderable:true, searchable:false},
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
            $(document).on('input', '.input-control', function() {
                var idx = $(this).data('idx');
                var idxmax = 0;
                $(".table-body tr td input[data-idx]").each(function() {
                    var value = $(this).attr("data-idx");
                    idxmax = idxmax < value ? value : idxmax;
                });
                var berat_netto = parseFloat($('#berat-netto-' + idx).val()) || 0;
                var berat_kusam = parseFloat($('#berat-kusam-' + idx).val()) || 0;
                var berat_tidak_kusam = parseFloat($('#berat-tidak-kusam-' + idx).val()) || 0;
                var susut = parseFloat($('#berat-susut-' + idx).val()) || 0;
                var total_susut = berat_netto - berat_kusam - berat_tidak_kusam;
                $('#berat-susut-' + idx).val(total_susut);
                $('#berat-kusam-' + idx).on('click', function() {
                    $(this).select();
                    $(this).val('');
                }).on('change', function() {
                    $('#berat-susut-' + idx).val(total_susut);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#berat-kusam-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#berat-kusam-' + idx).val().length < 1) {
                            $('#berat-kusam-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#berat-kusam-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#berat-kusam-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    /* if (($('#berat-kusam-' + idx).val() == 0) || ($('#berat-tidak-kusam-' + idx).val() == 0)) {
                        $('#print-button-' + idx).addClass('disabled').attr('disabled', 'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } else {
                        $('#print-button-' + idx).removeClass('disabled').removeAttr('disabled','disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } */
                    $('#print-button-' + idx).removeClass('disabled').removeAttr('disabled', 'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                $('#berat-tidak-kusam-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    /* $('#berat-bersih-' + idx).val(total_bersih); */
                    $('#berat-susut-' + idx).val(total_susut);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#berat-tidak-kusam-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#berat-tidak-kusam-' + idx).val().length < 1) {
                            $('#berat-tidak-kusam-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#berat-tidak-kusam-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#berat-tidak-kusam-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#berat-susut-' + idx).val(total_susut);
                    /* if (($('#berat-kusam-' + idx).val() == 0) && ($('#berat-tidak-kusam-' + idx).val() == 0)) {
                        $('#print-button-' + idx).addClass('disabled').attr('disabled', 'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } else {
                        $('#print-button-' + idx).removeClass('disabled').removeAttr('disabled','disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } */
                    $('#print-button-' + idx).removeClass('disabled').removeAttr('disabled', 'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
            });
            $(document).on('input', '.searchbarcode', function() {
                $('.searchbarcode').focus();
                var delay = 500;
                var barcode = $('.searchbarcode').val();
                var url_search_barcode = '{{ route('cari-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label]) }}';
                setTimeout(function() {
                    $.ajax({
                        url: url_search_barcode,
                        type: 'GET',
                        enctype: 'multipart/form-data',
                        data: {
                            'searchbarcode': barcode
                        },
                        async: true,
                        dataType: 'json',
                        beforeSend: function() {},
                        success: function(data) {
                            if (data.code == 0) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountPreCracking();
                                reloadNetWeightPreCracking();
                                reloadGrossWeightPreCracking();
                                $('.searchbarcode').select().val('').focus();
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
                                reloadCountPreCracking();
                                reloadNetWeightPreCracking();
                                reloadGrossWeightPreCracking();
                                $('.save-all-row').removeAttr('disabled', 'disabled');
                                $('.searchbarcode').select().val('').focus();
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
                            } else if (data.code == 2) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountPreCracking();
                                reloadNetWeightPreCracking();
                                reloadGrossWeightPreCracking();
                                $('.searchbarcode').select().val('').focus();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'warning',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    toast: true
                                });
                                //error.play();
                                //clearconsole();
                            }
                        },
                        error: function(data, xhr, status, error) {
                            errorMessageToast();
                            //error.play();
                            //clearconsole();
                        }
                    });
                }, delay);
            }).on('keyup', '.searchbarcode', function() {
                $('.searchbarcode')[0].onpaste = e => e.preventDefault();
                /* let inputStart, inputStop;
                var lastInput;
                let checkValidity = () => {
                    if ($('.searchbarcode').val().length < 7) {
                        $('.searchbarcode').val('');
                    } else {}
                    timeout = false;
                }
                let timeout = false;
                $('.searchbarcode').keypress(function(e) {
                    if (performance.now() - lastInput > 500) {
                        $('.searchbarcode').val('');
                    }
                    lastInput = performance.now();
                    if (!timeout) {
                        timeout = setTimeout(checkValidity, 500);
                    }
                }); */
            }).on('click', '.searchbarcode', function() {
                $(this).select();
            });
            $(document).on('click', '.printed', function() {
                var id = $(this).closest('tr').find('#loop-delete').val();
                var berat_netto = $(this).closest('tr').find('.berat-netto').val();
                var berat_kusam = $(this).closest('tr').find('.berat-kusam').val();
                var berat_tidak_kusam = $(this).closest('tr').find('.berat-tidak-kusam').val();
                var susut = $(this).closest('tr').find('.susut').val();
                var url_printed = '{{ route('simpan-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label, ':tid']) }}';
                url_printed = url_printed.replace(':tid', id);
                var url_printing = '{{ route('print-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label, ':tid']) }}';
                url_printing = url_printing.replace(':tid', id);
                $.ajax({
                    url: url_printed,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        berat_netto: berat_netto,
                        berat_kusam: berat_kusam,
                        berat_tidak_kusam: berat_tidak_kusam,
                        susut: susut
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountPreCracking();
                            reloadNetWeightPreCracking();
                            reloadGrossWeightPreCracking();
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
                            centeredPopup(url_printing, 'myWindow', '1024', '600', 'yes');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountPreCracking();
                            reloadNetWeightPreCracking();
                            reloadGrossWeightPreCracking();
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
                        //error.play();
                        //clearconsole();
                    }
                });
                $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                /* $('#berat-kusam-' + id).attr('readonly', 'readonly');
                $('#berat-tidak-kusam-' + id).attr('readonly', 'readonly'); */
                $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                if ($(this).closest('.printed').html() == '<em class="icon ni ni-printer-fill"></em>') {
                    $('.save-all-row').attr('disabled', 'disabled').attr('title', 'Anda harus mengisi dan print beberapa label terlebih dahulu');
                } else {
                    $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title', 'Anda harus mengisi dan print beberapa label terlebih dahulu');
                }
            });
            $(document).on('click', '.reset-selected-row', function() {
                var id = $(this).closest('tr').find('#loop-delete').val();
                var url_delete = "{{ route('hapus-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label, ':tid']) }}";
                url_delete = url_delete.replace(':tid', id);
                $.ajax({
                    url: url_delete,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        no_bagian: id
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountPreCracking();
                            reloadNetWeightPreCracking();
                            reloadGrossWeightPreCracking();
                            $('.searchbarcode').select().val('').focus();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountPreCracking();
                            reloadNetWeightPreCracking();
                            reloadGrossWeightPreCracking();
                            reloadDotsNotifications();
                            $('.searchbarcode').select().val('').focus();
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
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.save-all-row', function() {
                var url_save_all = '{{ route('simpan-all-pre-cracking', ['id' => $dataPreCracking->id, 'sid' => $dataPreCracking->id_label]) }}';
                window.location.href = url_save_all;
            });
        });
    </script>
@endsection
