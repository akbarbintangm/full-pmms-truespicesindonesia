@extends('layouts.app')

@section('title-page')
    Detail Transfer Produksi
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
    has-sub active current-page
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
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('transfer-produksi') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Transfer Produksi
                                        </h3>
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
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" data-toggle="modal" data-target="#add-karung"
                                                                class="dropdown-toggle btn btn-primary "
                                                                data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-plus-c"></em><span><span
                                                                        class="d-none d-md-inline">Tambah Karung</span></a>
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
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <!-- With Footer Header -->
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
                                                                <h5 class="card-title">Total Karung : <b class="total-sack">
                                                                        @if (empty($countTotalDetailProduction))
                                                                            0
                                                                        @else
                                                                            {{ $countTotalDetailProduction }}
                                                                        @endif
                                                                    </b>
                                                                    Bag
                                                                </h5>
                                                                <p class="card-text">Permintaan :
                                                                    {{ $dataDetailProductions->jumlah_permintaan }} Karung
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <p class="form-label"><span><em class="icon ni ni-info mr-2"
                                                                            data-toggle="tooltip"
                                                                            title="Berat Sak (Kg)"></em></span>{{ $countTotalSackWeight->berat_sak }}
                                                                    Kg</p>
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
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <p class="form-label text-danger blink">
                                                    <span class="iconify mr-1" data-icon="clarity:warning-standard-solid"
                                                        data-width="20"></span>
                                                    Klik disini, untuk memulai scan label!
                                                </p>
                                                {{-- <form
                                                    action="{{ route('save-transfer-produksi', ['id' => $dataDetailProductions->id, 'sid' => $dataDetailProductions->id_label]) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf --}}
                                                <div class="row">
                                                    <div class="form-group col-10">
                                                        <input type="text" name="searchbarcode" id="searchbarcode"
                                                            class="searchbarcode form-control form-control-xl form-control-outlined outlined"
                                                            placeholder="Klik disini, untuk melakukan scan label">
                                                    </div>
                                                    @if (empty($countTotalDetailProduction))
                                                        <button type="button"
                                                            class="save-all-row btn btn-primary mb-4 col-2"
                                                            style="font-size: 1.2em" disabled="disabled">
                                                            <em class="icon ni ni-chevron-right-fill-c"></em>
                                                            <span>Simpan</span>
                                                        </button>
                                                    @else
                                                        <button type="button"
                                                            class="save-all-row btn btn-primary mb-4 col-2"
                                                            style="font-size: 1.2em">
                                                            <em class="icon ni ni-chevron-right-fill-c"></em>
                                                            <span>Simpan</span>
                                                        </button>
                                                    @endif
                                                </div>
                                                <table class="{{-- datatable-init --}} table">
                                                    <thead>
                                                        <tr>
                                                            <th>No. Sak</th>
                                                            <th>Barcode</th>
                                                            <th>Berat Bruto (Kg)</th>
                                                            <th>Berat Sak (Kg)</th>
                                                            <th>Berat Netto Bahan Baku (Kg)</th>
                                                            <th>Berat Bersih (Kg)</th>
                                                            <th>Susut (Kg)</th>
                                                            <th>Simpan</th>
                                                            <th>Reset</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-body">
                                                        @if (empty($allDetailProductions))
                                                            {{-- empty state --}}
                                                        @else
                                                            @foreach ($allDetailProductions as $allDetailProductions)
                                                                <tr data-id="{{ $allDetailProductions->no_bagian }}">
                                                                    <td>
                                                                        <b
                                                                            id="number-{{ $allDetailProductions->no_bagian }}">{{ $allDetailProductions->no_bagian }}</b>
                                                                        <input type="number" id="loop-delete"
                                                                            class="loop-delete" name="loop-delete"
                                                                            value="{{ $allDetailProductions->no_bagian }}"
                                                                            hidden>
                                                                        <input type="number"
                                                                            id="id-{{ $allDetailProductions->no_bagian }}"
                                                                            class="no-bagian-{{ $allDetailProductions->no_bagian }}"
                                                                            name="transfer[{{ $allDetailProductions->no_bagian }}][no_bagian]"
                                                                            value="{{ $allDetailProductions->no_bagian }}"
                                                                            hidden>
                                                                        <input type="number"
                                                                            id="no-bagian-{{ $allDetailProductions->no_bagian }}"
                                                                            class="no-bagian-{{ $allDetailProductions->no_bagian }}"
                                                                            name="transfer[{{ $allDetailProductions->no_bagian }}][no_bagian]"
                                                                            value="{{ $allDetailProductions->no_bagian }}"
                                                                            hidden>
                                                                        <input type="number"
                                                                            id="id-label-{{ $allDetailProductions->id_label }}"
                                                                            class="id-label-{{ $allDetailProductions->id_label }}"
                                                                            name="transfer[{{ $allDetailProductions->id_label }}][id_label]"
                                                                            value="{{ $allDetailProductions->id_label }}"
                                                                            hidden>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <p>{{ $allDetailProductions->label_detail }}
                                                                            </p>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <input
                                                                                data-idx="{{ $allDetailProductions->no_bagian }}"
                                                                                id="berat-bruto-{{ $allDetailProductions->no_bagian }}"
                                                                                name="transfer[{{ $allDetailProductions->no_bagian }}][berat_bruto]"
                                                                                type="number"
                                                                                class="input-control form-control form-control-xl form-control-outlined"
                                                                                placeholder="0"
                                                                                value="{{ $allDetailProductions->berat_bruto_tf }}">
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <input
                                                                                data-idx="{{ $allDetailProductions->no_bagian }}"
                                                                                id="berat-sak-{{ $allDetailProductions->no_bagian }}"
                                                                                name="transfer[{{ $allDetailProductions->no_bagian }}][berat_sak]"
                                                                                type="number"
                                                                                class="input-control form-control form-control-xl form-control-outlined"
                                                                                placeholder="0"
                                                                                value="{{ $allDetailProductions->berat_sak_tf }}"
                                                                                readonly>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <input
                                                                                data-idx="{{ $allDetailProductions->no_bagian }}"
                                                                                id="berat-netto-{{ $allDetailProductions->no_bagian }}"
                                                                                name="transfer[{{ $allDetailProductions->no_bagian }}][berat_netto]"
                                                                                type="number"
                                                                                class="input-control form-control form-control-xl form-control-outlined"
                                                                                placeholder="0"
                                                                                value="{{ $allDetailProductions->berat_netto_tf }}"
                                                                                readonly>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <input
                                                                                data-idx="{{ $allDetailProductions->no_bagian }}"
                                                                                id="berat-bersih-{{ $allDetailProductions->no_bagian }}"
                                                                                name="transfer[{{ $allDetailProductions->no_bagian }}][berat_bersih]"
                                                                                type="number"
                                                                                class="input-control form-control form-control-xl form-control-outlined"
                                                                                placeholder="0"
                                                                                value="{{ $allDetailProductions->berat_bersih }}"
                                                                                readonly>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <input
                                                                                data-idx="{{ $allDetailProductions->no_bagian }}"
                                                                                id="berat-susut-{{ $allDetailProductions->no_bagian }}"
                                                                                name="transfer[{{ $allDetailProductions->no_bagian }}][berat_susut]"
                                                                                type="number"
                                                                                class="input-control form-control form-control-xl form-control-outlined"
                                                                                placeholder="0"
                                                                                value="{{ $allDetailProductions->susut }}"
                                                                                readonly>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @if ($allDetailProductions->berat_bruto_tf != 0 || $allDetailProductions->berat_bruto_tf != null)
                                                                            <a data-idx="{{ $allDetailProductions->no_bagian }}"
                                                                                id="print-button-{{ $allDetailProductions->no_bagian }}"
                                                                                class="text-light printed btn btn-primary mb-3 text-right"><em
                                                                                    class="icon ni ni-check"></em></a>
                                                                        @else
                                                                            <a data-idx="{{ $allDetailProductions->no_bagian }}"
                                                                                id="print-button-{{ $allDetailProductions->no_bagian }}"
                                                                                class="text-light printed btn btn-primary mb-3 text-right disabled"
                                                                                disabled="disabled"><em
                                                                                    class="icon ni ni-printer-fill"></em></a>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <a
                                                                            class="reset-selected-row btn-block btn btn-danger">
                                                                            <em class="icon ni ni-undo"></em>
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                                {{-- </form> --}}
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

    <div class="modal fade" tabindex="-1" id="add-karung">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Karung</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label">No. Karung (Terakhir)</label>
                                    <input type="number" class="form-control" id="pay-amount" placeholder="0003"
                                        disabled>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label">Jumlah Karung</label>
                                    {{-- <input type="number" class="form-control" id="pay-amount" placeholder="Cth: 10"> --}}
                                    <div class="form-group"> <label class="form-label">Number Spinner Basic</label>
                                        <div class="form-control-wrap number-spinner-wrap">
                                            <button class="btn btn-icon btn-outline-light number-spinner-btn number-minus"
                                                data-number="minus"><em class="icon ni ni-minus"></em>
                                            </button>
                                            <input type="number" class="form-control number-spinner" value="0">
                                            <button class="btn btn-icon btn-outline-light number-spinner-btn number-plus"
                                                data-number="plus"><em class="icon ni ni-plus"></em>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="print-detail">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Detail Transfer Produksi</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Label <strong>{{ $dataDetailProductions->label }}</strong>
                                ini?</label>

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
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript">
        window.onload = function() {
            document.getElementById("searchbarcode").focus();
        }
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var data_permintaan = parseInt({{ $dataDetailProductions->jumlah_permintaan }});
            var total_sack = parseInt($('.total-sack').html());
            var scntDiv = $('.table-body');
            var i = $('.table-body tr').length;
            var loop = 0;
            $(document).on('change', function() {
                if (total_sack > data_permintaan - 1) {
                    $('.searchbarcode').attr('disabled', 'disabled');
                } else {
                    $('.searchbarcode').removeAttr('disabled', 'disabled');
                }
            }).on('ready', function() {
                if (total_sack > data_permintaan - 1) {
                    $('.searchbarcode').attr('disabled', 'disabled');
                } else {
                    $('.searchbarcode').removeAttr('disabled', 'disabled');
                }
            });
            if (total_sack > data_permintaan - 1) {
                $('.searchbarcode').attr('disabled', 'disabled');
            } else {
                $('.searchbarcode').removeAttr('disabled', 'disabled');
            }
            $('.save-all-row') /* .attr('disabled','disabled') */ .attr('title',
                'Anda harus mengisi dan print beberapa label terlebih dahulu');
            /* $('.reset-all-row').attr('disabled','disabled'); */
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
                $('#print-button-' + idx).on('click', function(e) {
                    e.preventDefault();
                    var id = $(this).closest('tr').find('#loop-delete').val();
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
                        async: false,
                        success: function(response) {
                            $(this).closest('.printed').html(
                                '<em class="icon ni ni-check"></em>');
                            if ($(this).closest('.printed').html() ==
                                '<em class="icon ni ni-printer-fill"></em>') {
                                $('.save-all-row').attr('disabled', 'disabled').attr(
                                    'title',
                                    'Anda harus mengisi dan print beberapa label terlebih dahulu'
                                );
                            } else {
                                $('.save-all-row').removeAttr('disabled', 'disabled')
                                    .removeAttr('title',
                                        'Anda harus mengisi dan print beberapa label terlebih dahulu'
                                    );
                            }
                        },
                        error: function(xhr, status, error) {}
                    });
                });
            });
            $('.searchbarcode').on('input', function() {
                $('.searchbarcode').focus();
                var barcode = $('.searchbarcode').val();
                var url_search_barcode =
                    "{{ route('cari-transfer-produksi', ['id' => $dataDetailProductions->id]) }}";
                $.ajax({
                    url: url_search_barcode,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        'searchbarcode': barcode
                    },
                    dataType: 'json',
                    success: 'success',
                    success: function(data) {
                        if ((!data) || ($.trim(data) == '') || ($.trim(data) == null) || (
                                data == null)) {
                            $('.searchbarcode').select().val('').focus();
                        } else {
                            if (data.table_data) {
                                $('.table-body').append(data.table_data);
                                total_sack = total_sack + 1;
                                $('.total-sack').html(total_sack);
                                $('.save-all-row').removeAttr('disabled', 'disabled');
                                $('.searchbarcode').select().val('').focus();
                                if (total_sack > data_permintaan - 1) {
                                    $('.searchbarcode').attr('disabled', 'disabled');
                                } else {
                                    $('.searchbarcode').removeAttr('disabled', 'disabled');
                                }
                            } else if (data.warning_data) {
                                $('.searchbarcode').select().val('').focus();
                                /* Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: data.warning_data,
                                }); */
                                if (total_sack > data_permintaan - 1) {
                                    $('.searchbarcode').attr('disabled', 'disabled');
                                } else {
                                    $('.searchbarcode').removeAttr('disabled', 'disabled');
                                }
                            } else if (data.lost_data) {
                                $('.searchbarcode').select().val('').focus();
                                /* Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: data.lost_data,
                                }); */
                                if (total_sack > data_permintaan - 1) {
                                    $('.searchbarcode').attr('disabled', 'disabled');
                                } else {
                                    $('.searchbarcode').removeAttr('disabled', 'disabled');
                                }
                            } else {
                                $('.searchbarcode').select().val('').focus();
                            }
                        }
                    },
                    error: function(err, data) {
                        $('.searchbarcode').select().val('').focus();
                        /* Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Label tidak tersedia di kedatangan bahan baku!',
                        }); */
                    }
                });
                return false;
            }).on('keyup', function() {
                let inputStart, inputStop;
                $('.searchbarcode')[0].onpaste = e => e.preventDefault();
                var lastInput;
                let checkValidity = () => {
                    if ($('.searchbarcode').val().length < 7) {
                        $('.searchbarcode').val('');
                    } else {}
                    timeout = false;
                }
                let timeout = false;
                $('.searchbarcode').keypress(function(e) {
                    if (performance.now() - lastInput > 100) {
                        $('.searchbarcode').val('');
                    }
                    lastInput = performance.now();
                    if (!timeout) {
                        timeout = setTimeout(checkValidity, 100);
                    }
                });
            }).on('click', function() {
                $(this).select();
            });
            $(document).on('click', '.reset-selected-row', function() {
                var id = $(this).closest('tr').find('#loop-delete').val();
                total_sack = total_sack - 1;
                $('.total-sack').html(total_sack);
                var url_delete =
                    "{{ route('hapus-detail-transfer-produksi', ['id' => $dataDetailProductions->id, ':sid']) }}";
                url_delete = url_delete.replace(':sid', id);
                $.ajax({
                    url: url_delete,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        no_bagian: id
                    },
                    dataType: 'json',
                    async: false,
                    success: function(data) {
                        if (total_sack > data_permintaan - 1) {
                            $('.searchbarcode').attr('disabled', 'disabled');
                        } else {
                            $('.searchbarcode').removeAttr('disabled', 'disabled');
                        }
                    },
                    error: function(xhr, status, error) {}
                });
                if (id > 1) {
                    $(this).closest('tr').remove();
                    $(this).parent().parent().remove();
                    i--;
                    if (total_sack > data_permintaan - 1) {
                        $('.searchbarcode').attr('disabled', 'disabled');
                    } else {
                        $('.searchbarcode').removeAttr('disabled', 'disabled');
                    }
                } else if (id = 1) {
                    $(this).closest('tr').remove();
                    $(this).parent().parent().remove();
                    if (total_sack > data_permintaan - 1) {
                        $('.searchbarcode').attr('disabled', 'disabled');
                    } else {
                        $('.searchbarcode').removeAttr('disabled', 'disabled');
                    }
                    $('.total-sack').html(total_sack);
                }
                return false;
            });
            $('.save-all-row').on('click', function() {
                var url_save_all = "{{ route('transfer-produksi') }}";
                window.location.href = url_save_all;
            });
        });
    </script>
@endsection
