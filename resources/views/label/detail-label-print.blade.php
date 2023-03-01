@extends('layouts.app')

@section('title-page')
    Incoming - {{ $dataLabel->label }}
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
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
                                            <a href="{{ route('label-print') }}"><em class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Incoming Bahan Baku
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
                                                    {{-- <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="modal" data-target="#print-detail"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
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
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card card-bordered">
                                                    <div class="card-header border-bottom text-primary font-weight-bold bg-white">
                                                        <div class="row">
                                                            <div class="col-lg">
                                                                <em class="icon ni ni-scan mr-2"></em>{{ $dataLabel->label }}
                                                            </div>
                                                            <div class="col-lg text-right">
                                                                <p class="card-text text-right">
                                                                    <em class="icon ni ni-user-alt mr-2"></em>{{ $dataLabel->created_by }} - {{ date('l, d M Y H:i:s', strtotime($dataLabel->created_at)) }} WIB
                                                                </p>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                <h5 class="card-title">{{ $dataLabel->kode_bahan_baku }} -
                                                                    {{ $dataLabel->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em class="icon ni ni-user-alt mr-2"></em>{{ $dataLabel->kode_supplier }}
                                                                    - {{ $dataLabel->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">0</b> Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class="my-3">
                                                            <div class="row g-4">
                                                                <div class="col-4">
                                                                    <div class="nk-order-ovwg-data buy border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-estimation">{{ $dataLabel->berat_estimasi }}</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-arrow-down-left"></em>
                                                                            Total Berat Estimasi</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4">
                                                                    <div class="nk-order-ovwg-data sell border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-actual text-danger">0</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-arrow-up-left"></em>
                                                                            Total Berat Aktual</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4">
                                                                    <div class="nk-order-ovwg-data sell border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-actual-after-sample text-danger">0</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-policy-fill"></em>
                                                                            Total Berat Setelah Pengambilan Sample</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-footer border-top text-muted">
                                                    <div class="row">
                                                        <div class="col-xl-4">
                                                            <div class="form-control-wrap">
                                                                <label for=""><span class="iconify mr-1" data-icon="healthicons:weight-outline"></span>Berat
                                                                    Sak (Kg)</label>
                                                                <div class="input-group form-control-select">
                                                                    @if (empty($countTotalSackWeight->berat_sak))
                                                                        <select class="form-control sak-select is-invalid" style="cursor: pointer;">
                                                                            <option disabled="disabled" selected="selected" value="default_option">- Berat Sak(Kg)
                                                                                -</option>
                                                                        </select>
                                                                        <div class="input-group-append">
                                                                            <button aria-expanded="false" aria-haspopup="true" class="btn btn-outline-secondary dropdown-toggle px-4" data-toggle="dropdown" type="button">Action</button>
                                                                            <div class="dropdown-menu">
                                                                                <button class="dropdown-item add-sack" data-target="#add-berat-sak" data-toggle="modal"><em class="icon ni ni-plus-round-fill mr-2"></em>Tambah
                                                                                    Berat Sak</button>
                                                                                <button class="reset-all-row dropdown-item"><em class="icon ni ni-undo mr-2" disabled="disabled"></em>Reset</button>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <select class="form-control sak-select is-valid" disabled="disabled" style="cursor: pointer;">
                                                                            <option selected="selected" value="{{ $countTotalSackWeight->berat_sak }}">
                                                                                {{ $countTotalSackWeight->berat_sak }}
                                                                                Kg
                                                                            </option>
                                                                        </select>
                                                                        <div class="input-group-append">
                                                                            <button aria-expanded="false" aria-haspopup="true" class="btn btn-outline-secondary dropdown-toggle px-4" data-toggle="dropdown" type="button">Action</button>
                                                                            <div class="dropdown-menu">
                                                                                <button class="dropdown-item add-sack" data-target="#add-berat-sak" data-toggle="modal" disabled="disabled"><em class="icon ni ni-plus-round-fill mr-2"></em>Tambah
                                                                                    Berat Sak</button>
                                                                                <button class="reset-all-row dropdown-item"><em class="icon ni ni-undo mr-2"></em>Reset</button>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-4">
                                                            <label for=""><span class="iconify mr-1" data-icon="healthicons:weight-outline"></span>Pengambilan Berat Sample (Kg)</label>
                                                            <div class="form-control-wrap">
                                                                <div class="input-group">
                                                                    @if (empty($countTotalSampleWeight))
                                                                        <input class="form-control input-sample" placeholder="Cth : 0.1 Kg" type="number" value="{{ $countTotalSampleWeight ? $countTotalSampleWeight : 0.0 }}">
                                                                        <div class="input-group-append">
                                                                            <button class="btn btn-outline-primary btn-dim save-sample"><em class="ni ni-check"></em></button>
                                                                        </div>
                                                                    @else
                                                                        <input class="form-control input-sample" placeholder="Cth : 0.1 Kg" readonly type="number" value="{{ $countTotalSampleWeight }}">
                                                                        <div class="input-group-append">
                                                                            <button class="btn btn-outline-primary btn-dim reset-sample"><em class="ni ni-undo"></em></button>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-4">
                                                            <label for=""><em class="ni ni-notes mr-1"></em>Notes</label>
                                                            <div class="form-control-wrap">
                                                                <div class="input-group">
                                                                    @if (empty($notes))
                                                                        <input class="form-control input-notes" placeholder="Cth : 0.1 Kg" type="text">
                                                                        <div class="input-group-append">
                                                                            <button class="btn btn-outline-primary btn-dim save-notes"><em class="ni ni-check"></em></button>
                                                                        </div>
                                                                    @else
                                                                        <input class="form-control input-notes" placeholder="Cth : 0.1 Kg" readonly type="text" value="{{ $notes }}">
                                                                        <div class="input-group-append">
                                                                            <button class="btn btn-outline-primary btn-dim reset-notes"><em class="ni ni-undo"></em></button>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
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
                                                            <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> Gunakan
                                                                tombol reset di <strong>Berat Sak</strong> untuk
                                                                menghapus semua label.</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="text-right">
                                                        @if (empty($countTotalSackWeight->berat_sak) || $countTotalSackWeight->berat_sak == null)
                                                            {{-- <button class="print-all-row btn btn-primary mb-3 text-right" disabled="disabled"><em class="icon ni ni-printer"></em><span>Print
                                                                    Label</span></button> --}}
                                                            <button class="print-selected-row btn btn-primary mb-3 text-right" disabled="disabled"><em class="icon ni ni-printer"></em><span>Print
                                                                    Label</span></button>
                                                            <button class="save-all-row btn btn-secondary mb-3 text-right" disabled="disabled"><em class="icon ni ni-chevron-right-fill-c"></em><span>Simpan</span></button>
                                                            <button class="add-first-row btn btn-info position-fixed z-10 mb-3 mt-10 text-right" data-placement="top" data-toggle="tooltip" disabled="disabled" title="Tambah Label" type="button"><em class="icon ni ni-plus"></em></button>
                                                        @else
                                                            {{-- <button class="print-all-row btn btn-primary mb-3 text-right"><em class="icon ni ni-printer"></em><span>Print
                                                                    Label</span></button> --}}
                                                            <button class="print-selected-row btn btn-primary mb-3 text-right"><em class="icon ni ni-printer"></em><span>Print
                                                                    Label</span></button>
                                                            <button class="save-all-row btn btn-secondary mb-3 text-right"><em class="icon ni ni-chevron-right-fill-c"></em><span>Simpan</span></button>
                                                            <button class="add-first-row btn btn-info position-fixed z-10 mb-3 mt-10 text-right" data-placement="top" data-toggle="tooltip" title="Tambah Label" type="button"><em class="icon ni ni-plus"></em></button>
                                                        @endif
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
                                                            <th>No. Karung</th>
                                                            <th>Berat Timbangan (Kg)</th>
                                                            <th>Berat Sak (Kg)</th>
                                                            <th>Berat Netto (Kg)</th>
                                                            <th>Status</th>
                                                            <th>Print</th>
                                                            <th>Hapus</th>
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

    <div class="modal fade" id="add-berat-sak">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Berat Sak Baru</h5>
                    <button aria-label="Close" class="button-close-modal close" data-dismiss="modal" href="#">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-control-wrap">
                        <div class="input-group">
                            <input autocomplete="off" class="form-control" id="sak_baru" name="sak_baru" placeholder="0.2" type="text">
                            <div class="input-group-append">
                                <span class="input-group-text">Kg
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-save-sak btn btn-lg btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="print-detail">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Detail Incoming Bahan Baku</h5>
                    <button aria-label="Close" class="button-close-modal close" data-dismiss="modal" href="#">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Label <strong>{{ $dataLabel->label }}</strong> ini?</label>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn btn-lg btn-danger" type="submit"><em class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
        function getCountLabel(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var id = '{{ $dataLabel->id }}';
            var url = '{{ route('get-count-label-print', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-sack').html();
                },
                success: function(data) {
                    $('.total-sack').html(data.count_label);
                    //clearconsole();
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function getWeightsLabel(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var id = '{{ $dataLabel->id }}';
            var url = '{{ route('get-weights-label-print', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-actual').html();
                },
                success: function(data) {
                    $('.total-actual').html(data.weights_label);
                    var total_estimation = parseFloat($('.total-estimation').html()) || 0;
                    var total_actual = parseFloat($('.total-actual').html()) || 0;
                    if (total_actual >= total_estimation) {
                        $('.total-actual').removeClass('text-danger').addClass('text-dark');
                    } else if (total_actual <= total_estimation) {
                        $('.total-actual').addClass('text-danger').removeClass('text-dark');
                    } else if (total_actual == total_estimation) {
                        $('.total-actual').removeClass('text-danger').addClass('text-dark');
                    }
                    //clearconsole();
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function getWeightsSampleLabel(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var id = '{{ $dataLabel->id }}';
            var url = '{{ route('get-weights-sample-label-print', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-actual-after-sample').html();
                },
                success: function(data) {
                    $('.total-actual-after-sample').html(data.weights_label);
                    var total_estimation = parseFloat($('.total-estimation').html()) || 0;
                    var total_actual = parseFloat($('.total-actual-after-sample').html()) || 0;
                    if (total_actual >= total_estimation) {
                        $('.total-actual-after-sample').removeClass('text-danger').addClass('text-dark');
                    } else if (total_actual <= total_estimation) {
                        $('.total-actual-after-sample').addClass('text-danger').removeClass('text-dark');
                    } else if (total_actual == total_estimation) {
                        $('.total-actual-after-sample').removeClass('text-danger').addClass('text-dark');
                    }
                    //clearconsole();
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function getSackWeight(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var id = '{{ $dataLabel->id }}';
            var url = '{{ route('get-sak-label-print', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.sak-select').html(
                        '<option value="default_option" disabled selected>- Loading -</option>');
                },
                success: function(data) {
                    $('.sak-select').html(data.sack_weights);
                    //clearconsole();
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
            getCountLabel();
            getWeightsLabel();
            getWeightsSampleLabel();
            getSackWeight();
            getWeightsSampleLabel();
            var popupWindow = null;
            var total_sack = parseInt($('.total-sack').html());
            var total_estimation = parseFloat($('.total-estimation').html()) || 0;
            var total_actual = parseFloat($('.total-actual').html()) || 0;
            var total_actual_after_sample = parseFloat($('.total-actual-after-sample').html()) || 0;
            if (total_actual >= total_estimation) {
                $('.total-actual').removeClass('text-danger').addClass('text-dark');
            } else if (total_actual <= total_estimation) {
                $('.total-actual').addClass('text-danger').removeClass('text-dark');
            } else if (total_actual == total_estimation) {
                $('.total-actual').removeClass('text-danger').addClass('text-dark');
            }
            if (total_actual_after_sample >= total_actual) {
                $('.total-actual-after-sample').removeClass('text-danger').addClass('text-dark');
            } else if (total_actual_after_sample <= total_actual) {
                $('.total-actual-after-sample').addClass('text-danger').removeClass('text-dark');
            } else if (total_actual_after_sample == total_actual) {
                $('.total-actual-after-sample').removeClass('text-danger').addClass('text-dark');
            }
            var id_table = '{{ $dataLabel->id }}';
            var url_table = '{{ route('get-detail-label-print', ':id_table') }}';
            var url_table = url_table.replace(':id_table', id_table);
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: url_table,
                aLengthMenu: [
                    [25, 50, 100, 200, -1],
                    [25, 50, 100, 200, "All"]
                ],
                iDisplayLength: -1,
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'label_details.no_bagian',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'no_bagian',
                        name: 'label_details.no_bagian',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto',
                        name: 'label_details.berat_bruto',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'berat_sak',
                        name: 'label_details.berat_sak',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'berat_netto',
                        name: 'label_details.berat_netto',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'label_details.status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'print',
                        name: 'print',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'delete',
                        name: 'delete',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            $('.sak-select').on('click', function(e) {
                e.preventDefault();
                getSackWeight();
            });
            $(document).on('click', '.reset-sample', function(e) {
                e.preventDefault();
                $('.input-sample').val('').removeAttr('readonly', 'readonly');
                $(this).removeClass('reset-sample').addClass('save-sample').html('<em class="ni ni-check"></em>');
            })

            $(document).on('click', '.save-sample', function(e) {
                e.preventDefault();
                var sample_weight = $('.input-sample').val();
                $('.input-sample').attr('readonly', 'readonly');
                $(this).removeClass('save-sample').addClass('reset-sample').html('<em class="ni ni-undo"></em>');
                var url_sample = '{{ route('save-sample-weight', ['id' => $dataLabel->id]) }}';
                $.ajax({
                    url: url_sample,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        sample_weight: sample_weight,
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadDotsNotifications();
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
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
            })
            $(document).on('click', '.reset-notes', function(e) {
                e.preventDefault();
                $('.input-notes').val('').removeAttr('readonly', 'readonly');
                $(this).removeClass('reset-notes').addClass('save-notes').html('<em class="ni ni-check"></em>');
            })
            $(document).on('click', '.save-notes', function(e) {
                e.preventDefault();
                var sample_notes = $('.input-notes').val();
                $('.input-notes').attr('readonly', 'readonly');
                $(this).removeClass('save-notes').addClass('reset-notes').html('<em class="ni ni-undo"></em>');
                var url_notes = '{{ route('save-notes', ['id' => $dataLabel->id]) }}';
                $.ajax({
                    url: url_notes,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        sample_notes: sample_notes,
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadDotsNotifications();
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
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
            })
            var scntDiv = $('.table-body');
            var i = $('.table-body tr').length;
            var loop = 0;
            $('.add-first-row').attr('title', 'Anda harus pilih Berat Sak terlebih dahulu');
            $('.print-all-row').attr('disabled', 'disabled').attr('title', 'Anda harus pilih beberapa label terlebih dahulu');
            $('.print-selected-row').attr('disabled', 'disabled').attr('title', 'Anda harus pilih beberapa label terlebih dahulu');
            $('.reset-all-row').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: "Reset seluruh sak di label ini.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#E67E31',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let timerInterval;
                        Swal.fire({
                            title: 'Processing..',
                            timer: 2000,
                            timerProgressBar: true,
                            didOpen: () => {
                                Swal.showLoading()
                                const b = Swal.getHtmlContainer().querySelector('b')
                                timerInterval = setInterval(() => {
                                    b.textContent = Swal.getTimerLeft()
                                }, 100)
                            },
                            willClose: () => {
                                clearInterval(timerInterval)
                            }
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                var url_delete_all = '{{ route('hapus-semua-detail-label', ['id' => $dataLabel->id]) }}';
                                var id = {{ $dataLabel->id }};
                                $.ajax({
                                    url: url_delete_all,
                                    type: 'GET',
                                    _token: token,
                                    enctype: 'multipart/form-data',
                                    data: {
                                        id_label: id
                                    },
                                    dataType: 'json',
                                    async: true,
                                    beforeSend: function() {},
                                    success: function(data) {
                                        if (data.code == 0) {
                                            $('.table').DataTable().ajax.reload(null, false);
                                            getCountLabel();
                                            getWeightsLabel();
                                            getWeightsSampleLabel();
                                            Swal.fire({
                                                position: 'top-end',
                                                icon: 'error',
                                                title: data.message,
                                                showConfirmButton: false,
                                                timer: 5000,
                                                toast: true
                                            });
                                            //error.play();
                                            //clearconsole();
                                        } else if (data.code == 1) {
                                            $('.table-body tr').remove();
                                            $('.total-actual').html(0);
                                            $('.total-sack').html(0);
                                            $('.table').DataTable().ajax.reload(null, false);
                                            getCountLabel();
                                            getSackWeight();
                                            reloadDotsNotifications();
                                            $('.add-sack').removeAttr('disabled', 'disabled');
                                            $('.sak-select').removeAttr('disabled', 'disabled').addClass('is-invalid').removeClass('is-valid');
                                            $('.add-first-row').attr('disabled', 'disabled');
                                            $('.save-all-row').attr('disabled', 'disabled');
                                            Swal.fire(
                                                'Deleted!',
                                                'Seluruh sak berhasil di reset.',
                                                'success'
                                            );
                                            Swal.fire({
                                                position: 'top-end',
                                                icon: 'success',
                                                title: data.message,
                                                showConfirmButton: false,
                                                timer: 5000,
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
                        });
                    }
                });
            });
            $('.button-save-sak').on('click', function(e) {
                e.preventDefault();
                var sak_baru = $('#sak_baru').val();
                $.ajax({
                    url: '{{ route('tambah-berat-sak') }}',
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_sak: sak_baru
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            getCountLabel();
                            getSackWeight();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('#sak_baru').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            getCountLabel();
                            getSackWeight();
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
            });
            $(document).on('input', '.form-control', function() {
                var idx = $(this).data('idx');
                var idxmax = 0;
                var all_netto = 0;
                $(".table-body tr td input[data-idx]").each(function() {
                    var value = $(this).data("idx");
                    idxmax = idxmax < value ? value : idxmax;
                });
                var berat_bruto = parseFloat($('#berat-bruto-' + idx).val()) || 0;
                var berat_sak = parseFloat($('#berat-sak-' + idx).val()) || 0;
                var berat_netto = parseFloat($('#berat-netto-' + idx).val()) || 0;
                var total_netto = berat_bruto - berat_sak;
                $('.sak-select').on('change', function() {
                    $('#berat-sak-' + idx).val($('.sak-select').val());
                    $('#berat-netto-' + idx).val(total_netto);
                    $('.add-first-row').removeAttr('disabled', 'disabled').removeAttr('title',
                        'Anda harus pilih Berat Sak terlebih dahulu');
                    $('.sak-select').attr('disabled', 'disabled').removeClass('is-invalid')
                        .addClass('is-valid');
                    $('.add-sack').attr('disabled', 'disabled');
                    $('.reset-all-row').removeAttr('disabled', 'disabled');
                });
                $('#berat-bruto-' + idx).on('click', function() {
                    $(this).select();
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#berat-bruto-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#berat-bruto-' + idx).val().length < 1) {
                            $('#berat-bruto-' + idx).select().val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#berat-bruto-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#berat-bruto-' + idx).select().val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#berat-netto-' + idx).val(total_netto);
                    if ($('#berat-bruto-' + idx).val() == 0) {
                        $('#print-button-' + idx).addClass('disabled').attr('disabled', 'disabled')
                            .html('<em class="icon ni ni-printer-fill"></em>');
                    } else {
                        $('#print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                            'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    }
                    return false;
                });
                $('#berat-netto-' + idx).val(total_netto);
                $('#berat-sak-' + idx).on('change', function() {
                    $('#berat-netto-' + idx).val(total_netto);
                });
                for (i = 0; i <= idxmax; i++) {
                    $('#berat-sak-' + i).val($('.sak-select').val());
                    var total_all_netto = parseFloat($('#berat-netto-' + i).val()) || 0;
                    all_netto += total_all_netto;
                }
            });
            $(document).on('click', '.printed', function(e) {
                e.preventDefault();
                var id = $(this).closest('tr').find('#loop-delete').val();
                var berat_bruto = $(this).closest('tr').find('.berat-bruto').val();
                var berat_sak = $(this).closest('tr').find('.berat-sak').val();
                var total_netto = $(this).closest('tr').find('.berat-netto').val();
                var url_printed = '{{ route('save-print-label', ['id' => $dataLabel->id, ':sid']) }}';
                url_printed = url_printed.replace(':sid', id);
                var url_printing = '{{ route('print-label', ['id' => $dataLabel->id, ':sid']) }}';
                url_printing = url_printing.replace(':sid', id);
                $.ajax({
                    url: url_printed,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto: berat_bruto,
                        berat_sak: berat_sak,
                        berat_netto: total_netto
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            centeredPopup(url_printing, 'myWindow', '1024', '600', 'yes');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadDotsNotifications();
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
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
                $('#berat-bruto-' + id).attr('readonly', 'readonly');
                $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                if ($(this).closest('.printed').html() == '<em class="icon ni ni-printer-fill"></em>') {
                    $('.add-first-row').attr('disabled', 'disabled');
                    $('.save-all-row').attr('disabled', 'disabled').attr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                } else {
                    $('.add-first-row').removeAttr('disabled', 'disabled');
                    $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                }
            });
            $(document).on('click', '.add-first-row', function(e) {
                e.preventDefault();
                var berat_sak = $('.sak-select').val();
                var idp = '{{ $dataLabel->id }}';
                var url_add = '{{ route('add-detail-label-print', ':id') }}';
                url_add = url_add.replace(':id', idp);
                $.ajax({
                    url: url_add,
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: idp,
                        berat_sak: berat_sak
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            $('.add-first-row').attr('disabled', 'disabled');
                            $('.sak-select').removeClass('is-invalid').addClass('is-valid');
                            $('.save-all-row').attr('disabled', 'disabled');
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadDotsNotifications();
                            getCountLabel();
                            getWeightsLabel();
                            getWeightsSampleLabel();
                            $('.add-first-row').attr('disabled', 'disabled');
                            $('.sak-select').removeClass('is-invalid').addClass('is-valid');
                            $('.save-all-row').attr('disabled', 'disabled');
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
            $(document).on('click', '.delete-row', function(e) {
                e.preventDefault();
                var id = $(this).closest('tr').find('#loop-delete').val();
                var url_delete = "{{ route('hapus-detail-label', ['id' => $dataLabel->id, ':sid']) }}";
                url_delete = url_delete.replace(':sid', id);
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
                            method: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                no_bagian: id
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    getCountLabel();
                                    getWeightsLabel();
                                    getWeightsSampleLabel();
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
                                    reloadDotsNotifications();
                                    getCountLabel();
                                    getWeightsLabel();
                                    getWeightsSampleLabel();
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

                $('.add-first-row').removeAttr('disabled', 'disabled');
                $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                    'Anda harus mengisi dan print beberapa label terlebih dahulu');
            });
            $(document).on('click', '.save-all-row', function(e) {
                e.preventDefault();
                location.href = '{{ route('save-detail-label-print', ['id' => $dataLabel->id]) }}';
            });
            /* Sementara tidak dipakai */
            /* $(document).on('click', '.print-all-row', function(e) {
                e.preventDefault();
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('idx'));
                });
                var url_print_all = "{{ route('print-semua-label', [':id', ':data']) }}";
                var id = '{{ $dataLabel->id }}';
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':id', id);
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadDotsNotifications();
                getCountLabel();
                getWeightsLabel();
                getWeightsSampleLabel();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil Print Beberapa Label',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            }); */
            $(document).on('click', '.print-selected-row', function(e) {
                e.preventDefault();
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('idx'));
                });
                var url_print_all = "{{ route('print-label-x') }}?label=:label&number=:number";
                var id = '{{ $dataLabel->id }}';
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':label', id);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                /* centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes'); */
                location.href = url_print_all;
                reloadDotsNotifications();
                getCountLabel();
                getWeightsLabel();
                getWeightsSampleLabel();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil Print Beberapa Label',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $('.table tbody').on('click', '.checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-row').prop('disabled', !status_print);
                $('.print-selected-row').prop('disabled', !status_print);
            });
            $(document).on('click', '.check-all', function() {
                var checkAll = $('.check-all').prop('checked');
                if (checkAll) {
                    $('.checker').prop('checked', true);
                    $('.print-all-row').removeAttr('disabled', 'disabled');
                    $('.print-selected-row').removeAttr('disabled', 'disabled');
                } else {
                    $('.checker').prop('checked', false);
                    $('.print-all-row').attr('disabled', 'disabled');
                    $('.print-selected-row').attr('disabled', 'disabled');
                }
            });
        });
    </script>
@endsection
