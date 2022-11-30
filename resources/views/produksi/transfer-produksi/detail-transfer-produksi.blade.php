@extends('layouts.app')

@section('title-page')
    Detail Transfer Produksi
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
    active current-page
@endsection
@section('produksi-trasfer-data-menu-item')
    has-sub active current-page
@endsection
@section('cracking-data-menu-item')
@endsection
@section('produksi-harian-menu-item')
@endsection
@section('share-line-menu-item')
@endsection
@section('sortir-menu-item')
@endsection
@section('ultraviolet-menu-item')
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
                                        <h3 class="nk-block-title page-title">
                                            <a style="cursor: pointer;" onclick="history.back()">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Transfer Produksi
                                        </h3>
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
                                                    {{-- <li>
                                                        <div class="drodown">
                                                            <button data-toggle="modal" data-target="#add-karung" class="add-karung dropdown-toggle btn btn-primary " data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-plus-c"></em><span><span class="d-none d-md-inline">Tambah Karung</span></button>
                                                        </div>
                                                    </li> --}}
                                                    {{-- <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white" data-toggle="modal" data-target="#print-detail" data-toggle="dropdown"><em
                                                                    class="icon ni ni-printer mr-2">
                                                                </em>Export</a>
                                                        </div>
                                                    </li> --}}
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                @error('email')
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em
                                                            class="icon ni ni-scan mr-2"></em>{{ $dataDetailProductions->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">
                                                                    {{ $dataDetailProductions->kode_bahan_baku }} -
                                                                    {{ $dataDetailProductions->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataDetailProductions->kode_supplier }}
                                                                    - {{ $dataDetailProductions->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b
                                                                        class="total-sack">{{ $countTotalDetailProduction }}</b>
                                                                    Bag
                                                                </h5>
                                                                <p class="card-text">Permintaan : <span
                                                                        class="total-demand">{{ $dataDetailProductions->jumlah_permintaan }}</span>
                                                                    Karung</p>
                                                            </div>
                                                        </div>
                                                        <div class="mt-3">
                                                            <div class="nk-order-ovwg-data buy border-lighter rounded-lg">
                                                                <div class="amount text-dark">
                                                                    <b class="total-susut">0</b>
                                                                    <small class="currenct currency-usd">Kg</small>
                                                                </div>
                                                                <div class="title"><em
                                                                        class="icon ni ni-archived text-primary"></em>
                                                                    Total Berat Susut
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <p class="form-label">
                                                                    <span>
                                                                        <em class="icon ni ni-info mr-2"
                                                                            data-toggle="tooltip"
                                                                            title="Berat Sak (Kg)"></em>
                                                                    </span>
                                                                    {{ $countTotalSackWeight->berat_sak }} Kg
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataDetailProductions->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataDetailProductions->created_at)) }}
                                                                </p>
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
                                                <p class="form-label text-danger blink">
                                                    <span class="iconify mr-1" data-icon="clarity:warning-standard-solid"
                                                        data-width="20"></span>
                                                    Klik disini, untuk memulai scan label!
                                                </p>
                                                <div class="row form-group">
                                                    <div class="col-6 col-lg-6">
                                                        <div class=" form-control-wrap">
                                                            <div class="input-group">
                                                                <input autocomplete="off" type="text"
                                                                    name="searchbarcode" id="searchbarcode"
                                                                    class="searchbarcode form-control form-control-xl form-control-outlined outlined"
                                                                    placeholder="Klik disini, untuk melakukan scan label"
                                                                    autocomplete="off"
                                                                    @if ($dataDetailProductions->jumlah_permintaan == $countTotalDetailProduction ||
                                                                        $countTotalDetailProduction == $dataDetailProductions->jumlah_permintaan ||
                                                                        $dataDetailProductions->jumlah_permintaan <= $countTotalDetailProduction) disabled="disabled" @endif>
                                                                <div class="input-group-append">
                                                                    <button
                                                                        class="button-searchbarcode btn btn-outline-secondary dropdown-toggle px-4"
                                                                        type="button" aria-haspopup="true"
                                                                        aria-expanded="false">Cari</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3 col-lg-3">
                                                        <button type="button"
                                                            class="button-not-cracking btn btn-dark mb-4 btn-xl">
                                                            <em class="icon ni ni-check"></em>
                                                            <span>Tanpa Cracking</span>
                                                        </button>
                                                    </div>
                                                    <div class="col-3 col-lg-3">
                                                        @if (empty($countTotalDetailProduction))
                                                            <button type="button"
                                                                class="save-all-row btn btn-xl btn-primary btn-block"
                                                                disabled="disabled">
                                                                <em class="icon ni ni-chevron-right-fill-c"></em>
                                                                <span>Next Cracking</span>
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                class="save-all-row btn btn-xl btn-primary btn-block">
                                                                <em class="icon ni ni-chevron-right-fill-c"></em>
                                                                <span>Next Cracking</span>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="table-responsive-xl">
                                                    <table class="table w-100">
                                                        <thead>
                                                            <tr>
                                                                <th>No. Sak</th>
                                                                <th>Barcode</th>
                                                                <th>Berat Bruto (Kg)</th>
                                                                <th>Berat Sak (Kg)</th>
                                                                <th>Berat Netto Bahan Baku (Kg)</th>
                                                                <th>Berat Bersih (Kg)</th>
                                                                <th>Susut (Kg)</th>
                                                                <th>Status</th>
                                                                <th>Simpan</th>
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
    </div>

    <div class="modal fade" id="add-karung">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Karung</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="form-group">
                                <label class="form-label">No. Karung (Terakhir)</label>
                                <input autocomplete="off" type="number" class="form-control get-demand" id="get-demand"
                                    placeholder="0" disabled>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="form-group">
                                <div class="form-group"> <label class="form-label">Jumlah Karung</label>
                                    <div class="form-control-wrap number-spinner-wrap">
                                        <button class="btn btn-icon btn-outline-light number-spinner-btn number-minus"
                                            data-number="minus"><em class="icon ni ni-minus"></em></button>
                                        <input autocomplete="off" type="number"
                                            class="form-control number-spinner add-demand" value="0">
                                        <button class="btn btn-icon btn-outline-light number-spinner-btn number-plus"
                                            data-number="plus"><em class="icon ni ni-plus"></em></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="submit" class="button-add-demand btn btn-lg btn-primary">Simpan</button>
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
        window.onload = function() {
            document.getElementById("searchbarcode").focus();
        }

        function reloadSumTotalSusut(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('susut-detail-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-susut').html();
                },
                success: function(data) {
                    $('.total-susut').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadTotalDemand(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('demand-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-demand').html();
                    $('.get-demand').val();
                },
                success: function(data) {
                    $('.total-demand').html(data.count);
                    $('.get-demand').val(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountDetailTransferProduction(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-detail-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}',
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
                    var data_permintaan = parseInt($('.total-demand').html());
                    var total_sack = parseInt($('.total-sack').html());
                    if (data_permintaan == total_sack) {
                        $('.searchbarcode').attr('disabled', 'disabled');
                    } else if (total_sack == data_permintaan) {
                        $('.searchbarcode').attr('disabled', 'disabled');
                    } else if ((total_sack >= data_permintaan) || (total_sack == data_permintaan) || (
                            data_permintaan == total_sack)) {
                        $('.searchbarcode').attr('disabled', 'disabled');
                    } else if ((total_sack <= data_permintaan) || (data_permintaan >= total_sack)) {
                        $('.searchbarcode').removeAttr('disabled', 'disabled');
                    }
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
            reloadSumTotalSusut();
            reloadTotalDemand();
            reloadCountDetailTransferProduction();
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-detail-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'no_bagian',
                        name: 'production_details.no_bagian',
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
                        data: 'berat_bruto',
                        name: 'production_details.berat_bruto_tf',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_sak',
                        name: 'production_details.berat_sak_tf',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto',
                        name: 'production_details.berat_netto_tf',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bersih',
                        name: 'production_details.berat_bersih',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut',
                        name: 'production_details.susut',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'production_details.status',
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
            var scntDiv = $('.table-body');
            var i = $('.table-body tr').length;
            var loop = 0;
            $('.save-all-row').attr('title', 'Anda harus mengisi dan print beberapa label terlebih dahulu');
            $(document).on('input', '.input-control', function() {
                var idx = $(this).data('idx');
                var idxmax = 0;
                $(".table-body tr td input[data-idx]").each(function() {
                    var value = $(this).attr("data-idx");
                    idxmax = idxmax < value ? value : idxmax;
                });
                var berat_bruto = parseFloat($('#berat-bruto-' + idx).val()) || 0;
                var berat_sak = parseFloat($('#berat-sak-' + idx).val()) || 0;
                var berat_netto = parseFloat($('#berat-netto-' + idx).val()) || 0;
                var berat_bersih = parseFloat($('#berat-bersih-' + idx).val()) || 0;
                var berat_susut = parseFloat($('#berat-susut-' + idx).val()) || 0;
                var total_bersih = berat_bruto - berat_sak;
                var total_susut = berat_netto - total_bersih;
                $('#berat-bersih-' + idx).val(total_bersih);
                $('#berat-susut-' + idx).val(total_susut);
                $('#berat-bruto-' + idx).on('click', function() {
                    $(this).select();
                    $(this).val('');
                }).on('change', function() {
                    $('#berat-bersih-' + idx).val(total_bersih);
                    $('#berat-susut-' + idx).val(total_susut);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#berat-bruto-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#berat-bruto-' + idx).val().length < 1) {
                            $('#berat-bruto-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#berat-bruto-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#berat-bruto-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#berat-bersih-' + idx).val(total_bersih);
                    $('#berat-susut-' + idx).val(total_susut);
                    if ($('#berat-bruto-' + idx).val() == 0) {
                        $('#print-button-' + idx).addClass('disabled').attr('disabled', 'disabled')
                            .html('<em class="icon ni ni-printer-fill"></em>');
                    } else {
                        $('#print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                            'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    }
                });
                $('#berat-sak-' + idx).on('change', function() {
                    $('#berat-bersih-' + idx).val(total_bersih);
                    $('#berat-susut-' + idx).val(total_susut);
                });
            });
            $('.button-searchbarcode').on('click', function(e) {
                e.preventDefault;
                var barcode = $('.searchbarcode').val();
                var barcode_length = $('.searchbarcode').val().length;
                if (barcode != '' || barcode_length != 0) {
                    var url_search_barcode =
                        '{{ route('cari-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}';
                    $.ajax({
                        url: url_search_barcode,
                        type: 'GET',
                        _token: token,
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
                                reloadSumTotalSusut();
                                reloadTotalDemand();
                                reloadCountDetailTransferProduction();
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
                                reloadSumTotalSusut();
                                reloadTotalDemand();
                                reloadCountDetailTransferProduction();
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
                                reloadSumTotalSusut();
                                reloadTotalDemand();
                                reloadCountDetailTransferProduction();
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
                            //clearconsole();
                        }
                    });
                }
            });
            $('.searchbarcode').on('input', function() {
                    $('.searchbarcode').focus();
                }).on('click', function() {
                    $(this).val('').select();
                    $('.searchbarcode').focus();
                }).on('keyup', function() {
                    $('.searchbarcode')[0].onpaste = e => e.preventDefault();
                    let inputStart, inputStop;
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
                    });
                })
                .on('keypress', function(e) {
                    e.preventDefault;
                    setTimeout(() => {
                        $('.button-searchbarcode').click();
                        $('.searchbarcode').val('');
                    }, 250);
                    if (e.keyCode == "13" || e.key == "13") {
                        $('.button-searchbarcode').click();
                    }
                });
            $(document).on('click', '.printed', function(e) {
                e.preventDefault();
                var id = $(this).closest('tr').find('#loop-delete').val();
                var berat_bruto = $(this).closest('tr').find('.berat-bruto').val();
                var berat_sak = $(this).closest('tr').find('.berat-sak').val();
                var berat_netto = $(this).closest('tr').find('.berat-netto').val();
                var total_bersih = $(this).closest('tr').find('.berat-bersih').val();
                var total_susut = $(this).closest('tr').find('.susut').val();
                var url_printed =
                    '{{ route('save-detail-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label, ':tid']) }}';
                url_printed = url_printed.replace(':tid', id);
                $.ajax({
                    url: url_printed,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto: berat_bruto,
                        berat_sak: berat_sak,
                        berat_netto: berat_netto,
                        berat_bersih: total_bersih,
                        susut: total_susut
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadSumTotalSusut();
                            reloadTotalDemand();
                            reloadCountDetailTransferProduction();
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
                            $(this).closest('.printed').html(
                                '<em class="icon ni ni-check"></em>');
                            if ($(this).closest('.printed').html() ==
                                '<em class="icon ni ni-printer-fill"></em>') {
                                $('.save-all-row').attr('disabled', 'disabled').attr('title',
                                    'Anda harus mengisi dan print beberapa label terlebih dahulu'
                                    );
                            } else {
                                $('.save-all-row').removeAttr('disabled', 'disabled')
                                    .removeAttr('title',
                                        'Anda harus mengisi dan print beberapa label terlebih dahulu'
                                        );
                            }
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadSumTotalSusut();
                            reloadTotalDemand();
                            reloadCountDetailTransferProduction();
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
                $('#berat-bruto-' + id).attr('readonly', 'readonly');
                $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                if ($(this).closest('.printed').html() == '<em class="icon ni ni-printer-fill"></em>') {
                    $('.save-all-row').attr('disabled', 'disabled').attr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                } else {
                    $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                }
            });
            $(document).on('click', '.reset-selected-row', function(e) {
                e.preventDefault();
                var id = $(this).closest('tr').find('#loop-delete').val();
                var url_delete =
                    "{{ route('hapus-detail-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label, ':tid']) }}";
                url_delete = url_delete.replace(':tid', id);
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
                            url: url_delete,
                            type: 'GET',
                            enctype: 'multipart/form-data',
                            data: {
                                no_bagian: id
                            },
                            dataType: 'json',
                            async: true,
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadSumTotalSusut();
                                    reloadTotalDemand();
                                    reloadCountDetailTransferProduction();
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
                                    reloadSumTotalSusut();
                                    reloadTotalDemand();
                                    reloadCountDetailTransferProduction();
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
            $(document).on('click', '.add-karung', function(e) {
                e.preventDefault();
                reloadTotalDemand();
                reloadCountDetailTransferProduction();
            });
            $(document).on('click', '.button-add-demand', function(e) {
                e.preventDefault();
                var url_update_demand =
                    '{{ route('update-demand-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}';
                var get_demand = $('.get-demand').val();
                var add_demand = $('.add-demand').val();
                $.ajax({
                    url: url_update_demand,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        total_demand: add_demand
                    },
                    dataType: 'json',
                    async: true,
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadSumTotalSusut();
                            reloadTotalDemand();
                            reloadCountDetailTransferProduction();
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
                            reloadSumTotalSusut();
                            reloadTotalDemand();
                            reloadCountDetailTransferProduction();
                            reloadDotsNotifications();
                            $('.add-demand').val(0);
                            $('.button-close-modal').trigger('click');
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
            $(document).on('click', '.save-all-row', function(e) {
                e.preventDefault();
                var url_save_all =
                    '{{ route('save-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}';
                window.location.href = url_save_all;
            });
            $(document).on('click', '.button-not-cracking', function(e) {
                e.preventDefault();
                var url_save_all_without_cracking =
                    '{{ route('save-all-without-cracking', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label, 'success' => 'Simpan Transfer tanpa Cracking berhasil. Mohon isi data Share Line.']) }}';
                window.location.href = url_save_all_without_cracking;
            });
        });
    </script>
@endsection
