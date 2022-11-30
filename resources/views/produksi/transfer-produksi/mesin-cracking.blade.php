@extends('layouts.app')

@section('title-page')
    Cracking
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
@endsection
@section('cracking-data-menu-item')
    has-sub active current-page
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
                                            {{-- <a href="{{ route('pre-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label]) }}">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a> --}}
                                            <a
                                                href="{{ route('detail-transfer-produksi', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label]) }}">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Cracking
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
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="modal" data-target="#print-detail"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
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
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataCracking->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataCracking->kode_bahan_baku }}
                                                                    - {{ $dataCracking->nama_bahan_baku }}
                                                                </h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataCracking->kode_supplier }}
                                                                    -
                                                                    {{ $dataCracking->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">0</b> Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-sm-12">
                                                                    <div
                                                                        class="nk-order-ovwg-data buy border-lighter rounded-lg">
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
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <!-- <p class="form-label">
                                                                                <span>
                                                                                    <em class="icon ni ni-info mr-2" data-toggle="tooltip" title="Berat Sak (Kg)"></em>
                                                                                </span>
                                                                                {{ $countTotalSackWeight->berat_sak }} Kg
                                                                            </p> -->
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataCracking->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataCracking->created_at)) }}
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
                                                <div class="row">
                                                    <div class="col-lg text-right">
                                                        <button type="button"
                                                            class="button-not-cracking btn btn-dark mb-4 btn-xl"
                                                            style="font-size: 1.2em">
                                                            <em class="icon ni ni-check"></em>
                                                            <span>Tanpa Cracking</span>
                                                        </button>
                                                        <button type="button"
                                                            class="save-all-row btn btn-primary mb-4 btn-xl"
                                                            style="font-size: 1.2em">
                                                            <em class="icon ni ni-chevron-right-fill-c"></em>
                                                            <span>Simpan</span>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="table-responsive-xl">
                                                    <table class="display table w-100">
                                                        <thead>
                                                            <tr>
                                                                <th>No. Sak</th>
                                                                <th>Barcode</th>
                                                                <th>Berat Timbangan (Kg)</th>
                                                                <th>Berat Sak (Kg)</th>
                                                                <th>Berat Timbangan (Setelah Cracking = Kg)</th>
                                                                <th>Berat Netto (Setelah Cracking = Kg)</th>
                                                                <th>Susut (Kg)</th>
                                                                <th>Status</th>
                                                                <th>Simpan</th>
                                                                <th>Aksi</th>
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

    <div class="modal fade" id="print-detail">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Cracking</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Laporan <strong>{{ $dataCracking->label }}</strong>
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
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn-global-print btn btn-lg btn-success"><em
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
    <script type="text/javascript">
        function reloadCountCracking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-mesin-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label]) }}',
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

        function reloadSumShrinkCracking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('susut-mesin-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label]) }}',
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

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadCountCracking();
            reloadSumShrinkCracking();
            var popupWindow = null;
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-mesin-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'no_bagian',
                        name: 'crackings.no_bagian',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label_detail',
                        name: 'label_details.label_detail',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_tf_cracking',
                        name: 'crackings.berat_bruto_tf_cracking',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_sak_tf_cracking',
                        name: 'crackings.berat_sak_tf_cracking',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_cracking',
                        name: 'crackings.berat_bruto_cracking',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_cracking',
                        name: 'crackings.berat_netto_cracking',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut_cracking',
                        name: 'crackings.susut_cracking',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'crackings.status',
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
            $(document).on('input', '.input-control', function() {
                var idx = $(this).data('idx');
                var idxmax = 0;
                $(".table tr td input[data-idx]").each(function() {
                    var value = $(this).attr("data-idx");
                    idxmax = idxmax < value ? value : idxmax;
                });
                var net_berat_bruto_tf = parseFloat($('#net-berat-bruto-tf-' + idx).val()) || 0;
                var net_berat_sak_tf = parseFloat($('#net-berat-sak-tf-' + idx).val()) || 0;
                var net_berat_bruto = parseFloat($('#net-berat-bruto-cracking-' + idx).val()) || 0;
                var net_berat_netto = parseFloat($('#net-berat-netto-cracking-' + idx).val()) || 0;
                var net_berat_susut = parseFloat($('#net-berat-susut-cracking-' + idx).val()) || 0;
                net_total_netto = net_berat_bruto - net_berat_sak_tf;
                net_total_susut = net_berat_bruto_tf - net_total_netto;
                $('#net-berat-netto-cracking-' + idx).val(net_total_netto);
                $('#net-berat-susut-cracking-' + idx).val(net_total_susut);
                $('#net-berat-bruto-cracking-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#net-berat-netto-cracking-' + idx).val(net_total_netto);
                    $('#net-berat-susut-cracking-' + idx).val(net_total_susut);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#net-berat-bruto-cracking-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#net-berat-bruto-cracking-' + idx).val().length < 1) {
                            $('#net-berat-bruto-cracking-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#net-berat-bruto-cracking-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#net-berat-bruto-cracking-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#net-berat-netto-cracking-' + idx).val(net_total_netto);
                    $('#net-berat-susut-cracking-' + idx).val(net_total_susut);
                    $('#net-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
            });
            $(document).on('click', '.printed', function(e) {
                e.preventDefault();
                var id = $(this).closest('tr').find('#loop-delete').val();
                var fid = $(this).closest('tr').find('#fid').val();
                var berat_bruto_tf = $(this).closest('tr').find('.berat-bruto-tf').val();
                var berat_sak_tf = $(this).closest('tr').find('.berat-sak-tf').val();
                var berat_bruto = $(this).closest('tr').find('.berat-bruto-cracking').val();
                var berat_netto = $(this).closest('tr').find('.berat-netto-cracking').val();
                var berat_susut = $(this).closest('tr').find('.berat-susut-cracking').val();
                var url_printed =
                    '{{ route('simpan-mesin-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label, ':tid', ':fid']) }}';
                url_printed = url_printed.replace(':tid', id);
                url_printed = url_printed.replace(':fid', fid);
                $.ajax({
                    url: url_printed,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto_tf: berat_bruto_tf,
                        berat_sak_tf: berat_sak_tf,
                        berat_bruto: berat_bruto,
                        berat_netto: berat_netto,
                        berat_susut: berat_susut
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountCracking();
                            reloadSumShrinkCracking();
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
                            reloadCountCracking();
                            reloadSumShrinkCracking();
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
                $('#berat-bruto-cracking-' + id).attr('readonly', 'readonly');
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
                    "{{ route('hapus-mesin-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label, ':tid']) }}";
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
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountCracking();
                                    reloadSumShrinkCracking();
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
                                    reloadCountCracking();
                                    reloadSumShrinkCracking();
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
                    }
                })

            });
            $(document).on('click', '.btn-global-print', function(e) {
                e.preventDefault();
                var id_production = '{{ $dataForPrintCracking->id_production }}';
                var id_label = '{{ $dataForPrintCracking->id_label }}';
                var url = '{{ route('cracking-day') }}?production=:production&label=:label';
                url = url.replace(':production', id_production);
                url = url.replace(':label', id_label);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table').DataTable().ajax.reload(null, false);
                reloadCountCracking();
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
            $(document).on('click', '.save-all-row', function(e) {
                e.preventDefault();
                var url_save_all =
                    '{{ route('share-line', ['success' => 'Simpan Cracking berhasil. Mohon isi data Share Line.']) }}';
                window.location.href = url_save_all;
            });
            $(document).on('click', '.button-not-cracking', function(e) {
                e.preventDefault();
                var url_save_all_without_cracking =
                    '{{ route('save-all-without-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label, 'success' => 'Simpan Transfer tanpa Cracking berhasil. Mohon isi data Share Line.']) }}';
                window.location.href = url_save_all_without_cracking;
            });
        });
    </script>
@endsection
