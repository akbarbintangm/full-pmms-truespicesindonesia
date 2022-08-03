@extends('layouts.app')

@section('title-page')
    Detail Label Print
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

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection

@section('produksi-menu-item')
@endsection
@section('produksi-menu-content')
@endsection
@section('produksi-menu')
@endsection
@section('produksi-transfer-menu-item')
@endsection
@section('produksi-trasfer-data-menu-item')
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
                                            <a href="{{ route('label-print') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Label Print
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
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataLabel->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                <h5 class="card-title">{{ $dataLabel->kode_bahan_baku }} -
                                                                    {{ $dataLabel->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataLabel->kode_supplier }}
                                                                    - {{ $dataLabel->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">
                                                                        @if (empty($countTotalDetailLabel))
                                                                            0
                                                                        @else
                                                                            {{ $countTotalDetailLabel }}
                                                                        @endif
                                                                    </b> Bag
                                                                </h5>
                                                                {{-- <p class="card-text">Total Berat Estimasi : {{ $dataLabel->berat_estimasi }} Kg
                                                                </p>
                                                                <p class="card-text">Total Berat Aktual : 0 Kg
                                                                </p> --}}
                                                            </div>
                                                            <div class="col-xxl-4 my-3">
                                                                <div class="row g-4">
                                                                    <div class="col-sm-6 col-xxl-12">
                                                                        <div
                                                                            class="nk-order-ovwg-data buy border-lighter rounded-lg">
                                                                            <div class="amount text-dark">
                                                                                <b
                                                                                    class="total-estimation">{{ $dataLabel->berat_estimasi }}</b>
                                                                                <small
                                                                                    class="currenct currency-usd">Kg</small>
                                                                            </div>
                                                                            <div class="title"><em
                                                                                    class="icon ni ni-arrow-down-left"></em>
                                                                                Total Berat Estimasi</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6 col-xxl-12">
                                                                        <div
                                                                            class="nk-order-ovwg-data sell border-lighter rounded-lg">
                                                                            <div class="amount text-dark">
                                                                                <b class="total-actual">
                                                                                    @if (empty($countTotalWeightEstimation))
                                                                                        0
                                                                                    @else
                                                                                        {{ $countTotalWeightEstimation }}
                                                                                    @endif
                                                                                </b>
                                                                                <small
                                                                                    class="currenct currency-usd">Kg</small>
                                                                            </div>
                                                                            <div class="title"><em
                                                                                    class="icon ni ni-arrow-up-left"></em>
                                                                                Total Berat Aktual</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div><!-- .col -->
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <div class="row">
                                                                    <div class="col-xl-12">
                                                                        <div class="form-control-wrap">
                                                                            <label for=""><span class="iconify mr-1"
                                                                                    data-icon="healthicons:weight-outline"></span>Berat
                                                                                Sak (Kg)</label>
                                                                            <div class="input-group form-control-select">
                                                                                @if (empty($countTotalSackWeight->berat_sak))
                                                                                    <select
                                                                                        class="form-control sak-select is-invalid"
                                                                                        style="cursor: pointer;">
                                                                                        <option value="default_option"
                                                                                            disabled selected>- Berat Sak
                                                                                            (Kg) -</option>
                                                                                        <option value="0.2">0.2 Kg
                                                                                        </option>
                                                                                        <option value="0.5">0.5 Kg
                                                                                        </option>
                                                                                        <option value="1.0">1.0 Kg
                                                                                        </option>
                                                                                    </select>
                                                                                    <div class="input-group-append">
                                                                                        <button
                                                                                            class="reset-all-row btn btn-secondary mb-3 text-right"
                                                                                            disabled="disabled"><em
                                                                                                class="icon ni ni-undo"></em></button>
                                                                                    </div>
                                                                                @else
                                                                                    <select
                                                                                        class="form-control sak-select is-valid"
                                                                                        style="cursor: pointer;"
                                                                                        disabled="disabled">
                                                                                        <option value="default_option"
                                                                                            disabled>- Berat Sebelumnya -
                                                                                        </option>
                                                                                        <option
                                                                                            value="{{ $countTotalSackWeight->berat_sak }}"
                                                                                            selected>
                                                                                            {{ $countTotalSackWeight->berat_sak }}
                                                                                            Kg</option>
                                                                                        <option value="default_option"
                                                                                            disabled>- Berat Baru -</option>
                                                                                        <option value="0.2">0.2 Kg
                                                                                        </option>
                                                                                        <option value="0.5">0.5 Kg
                                                                                        </option>
                                                                                        <option value="1.0">1.0 Kg
                                                                                        </option>
                                                                                    </select>
                                                                                    <div class="input-group-append">
                                                                                        <button
                                                                                            class="reset-all-row btn btn-secondary mb-3 text-right"><em
                                                                                                class="icon ni ni-undo"></em></button>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right my-3">
                                                                    <em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataLabel->created_by }}
                                                                    <br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s', strtotime($dataLabel->created_at)) }}
                                                                    WIB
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
                                                {{-- <form
                                                    action="{{ route('save-detail-label-print', ['id' => $dataLabel->id]) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf --}}
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="alert alert-pro alert-danger mb-3" role="alert">
                                                            <div class="alert-text">
                                                                <h6>Attention</h6>
                                                                <small class="text-secondary"><em
                                                                        class="icon ni ni-bullet-fill mr-1"></em> Hapus
                                                                    setiap label harus dimulai dari bawah.</small><br>
                                                                <small class="text-secondary"><em
                                                                        class="icon ni ni-bullet-fill mr-1"></em> Gunakan
                                                                    tombol reset di <strong>Berat Sak</strong> untuk
                                                                    menghapus semua label.</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="text-right">
                                                            @if (empty($countTotalSackWeight->berat_sak) || $countTotalSackWeight->berat_sak == null)
                                                                <button class="add-first-row btn btn-info mb-3 text-right"
                                                                    disabled="disabled"><em
                                                                        class="icon ni ni-plus mr-2"></em>Tambah
                                                                    Label</button>
                                                                {{-- <button class="print-all-row btn btn-primary mb-3 text-right"><em
                                                                        class="icon ni ni-printer"></em><span>Print Label</span></button> --}}
                                                                {{-- <button class="save-all-row btn btn-secondary mb-3 text-right" disabled="disabled"><em
                                                                        class="icon ni ni-chevron-right-fill-c"></em><span>Simpan</span></button> --}}
                                                            @else
                                                                <button
                                                                    class="add-first-row btn btn-info mb-3 text-right"><em
                                                                        class="icon ni ni-plus mr-2"></em>Tambah Label</button>
                                                                <button
                                                                    class="print-all-row btn btn-primary mb-3 text-right"><em
                                                                        class="icon ni ni-printer"></em><span>Print
                                                                        Label</span></button>
                                                                {{-- <button
                                                                    class="save-all-row btn btn-secondary mb-3 text-right"><em
                                                                        class="icon ni ni-chevron-right-fill-c"></em><span>Simpan</span></button> --}}
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <table id="table" class="{{-- datatable-init --}} table">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <div
                                                                    class="custom-control custom-control-sm custom-checkbox">
                                                                    <input type="checkbox"
                                                                        class="custom-control-input check-all form-control"
                                                                        id="check-all">
                                                                    <label class="custom-control-label"
                                                                        for="check-all"></label>
                                                                </div>
                                                            </th>
                                                            <th>No. Karung</th>
                                                            <th>Berat Bruto (Kg)</th>
                                                            <th>Berat Sak (Kg)</th>
                                                            <th>Berat Netto (Kg)</th>
                                                            <th>Aksi</th>
                                                            {{-- <th></th> --}}
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-body">
                                                        @if (empty($dataDetailLabel))
                                                            {{-- Tambahkan empty state --}}
                                                        @else
                                                            @foreach ($dataDetailLabel as $dataDetailLabel)
                                                                <tr data-id="{{ $dataDetailLabel->no_bagian }}">
                                                                    <td style="width: 5px;">
                                                                        <div
                                                                            class="custom-control custom-control-sm custom-checkbox">
                                                                            <input
                                                                                data-idx="{{ $dataDetailLabel->no_bagian }}"
                                                                                id="check-{{ $dataDetailLabel->no_bagian }}"
                                                                                name="label[]" type="checkbox"
                                                                                class="check-{{ $dataDetailLabel->no_bagian }} checker custom-control-input form-control">
                                                                            <label class="custom-control-label"
                                                                                for="check-{{ $dataDetailLabel->no_bagian }}"></label>
                                                                        </div>
                                                                    </td>
                                                                    <td><b
                                                                            id="number-{{ $dataDetailLabel->no_bagian }}">{{ $dataDetailLabel->no_bagian }}</b>
                                                                        <input type="text" id="loop-delete"
                                                                            class="loop-delete" name="loop-delete"
                                                                            value="{{ $dataDetailLabel->no_bagian }}"
                                                                            hidden>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <input
                                                                                    data-idx="{{ $dataDetailLabel->no_bagian }}"
                                                                                    id="check-{{ $dataDetailLabel->no_bagian }}"
                                                                                    name="label[{{ $dataDetailLabel->no_bagian }}][check]"
                                                                                    type="checkbox"
                                                                                    class="check-{{ $dataDetailLabel->no_bagian }} checker custom-control-input form-control">
                                                                                <label class="custom-control-label"
                                                                                    for="check-{{ $dataDetailLabel->no_bagian }}"></label>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <input
                                                                                    data-idx="{{ $dataDetailLabel->no_bagian }}"
                                                                                    id="berat-sak-{{ $dataDetailLabel->no_bagian }}"
                                                                                    name="label[{{ $dataDetailLabel->no_bagian }}][berat_sak]"
                                                                                    type="number"
                                                                                    class="form-control form-control-xl form-control-outlined"
                                                                                    readonly placeholder="0"
                                                                                    value="{{ $dataDetailLabel->berat_sak }}">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <input
                                                                                    data-idx="{{ $dataDetailLabel->no_bagian }}"
                                                                                    id="berat-netto-{{ $dataDetailLabel->no_bagian }}"
                                                                                    name="label[{{ $dataDetailLabel->no_bagian }}][berat_netto]"
                                                                                    type="number"
                                                                                    class="form-control form-control-xl form-control-outlined"
                                                                                    readonly placeholder="0"
                                                                                    value="{{ $dataDetailLabel->berat_netto }}">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <a data-idx="{{ $dataDetailLabel->no_bagian }}"
                                                                            id="print-button-{{ $dataDetailLabel->no_bagian }}"
                                                                            class="text-light printed btn btn-primary  text-left">
                                                                            <em class="icon ni ni-check"></em>
                                                                        </a>
                                                                        <a
                                                                            class="delete-row btn btn-danger text-white text-left"><em
                                                                                class="icon ni ni-undo"></em></a>
                                                                    </td>
                                                                    {{-- <td>
                                                                        </td> --}}
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                                {{-- </form> --}}
                                            </div>
                                        </div><!-- .card-preview -->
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

    {{-- <div class="modal fade" tabindex="-1" id="add-karung">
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
                                    <label class="form-label">No. Urut Sak (Terakhir)</label>
                                    <input type="number" class="form-control" id="pay-amount" placeholder="0003"
                                        disabled>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label">Jumlah Karung</label>
                                    <input type="number" class="form-control" id="pay-amount" placeholder="Cth: 10">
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
    </div> --}}

    {{-- <div class="modal fade" tabindex="-1" id="add-photo">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambahkan Foto</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <input type="file" class="dropify" data-height="250">
                        </div>
                        <div class="form-group text-center">
                            <button type="button" data-target="#live-camera" data-toggle="modal"
                                class="btn btn-sm btn-primary"><em class="icon ni ni-camera mr-2"></em>Use
                                Camera</button>
                            <button type="submit" class="btn btn-sm btn-secondary"><em
                                    class="icon ni ni-camera mr-2"></em>Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="modal fade" tabindex="-1" id="live-camera">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Use Camera</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group text-center">
                            <div class="btn-group btn-group-toggle mb-3 btn-primary" data-toggle="buttons">
                                <label class="btn btn-primary active">
                                    <input type="radio" name="options" value="1" autocomplete="off" checked>
                                    Front Camera
                                </label>

                                <label class="btn btn-secondary">
                                    <input type="radio" name="options" value="2" autocomplete="off"> Back Camera
                                </label>
                            </div>
                        </div>
                        <video id="preview"></video>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-lg btn-primary rounded-xl mt-3"><em
                                    class="icon ni ni-focus"></em></button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="modal fade" tabindex="-1" id="modal-view">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Foto</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('lib/images/gfx/e.png') }}" class="img-thumbnail" alt="">
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@section('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <script type="text/javascript">
        $(document).on('ready', function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            var popupWindow = null;

            function centeredPopup(url, winName, w, h, scroll) {
                LeftPosition = (screen.width) ? (screen.width - w) / 2 : 0;
                TopPosition = (screen.height) ? (screen.height - h) / 2 : 0;
                settings =
                    'height=' + h + ',width=' + w + ',top=' + TopPosition + ',left=' + LeftPosition +
                    ',scrollbars=' + scroll +
                    ',resizable'
                popupWindow = window.open(url, winName, settings)
            }
            var total_estimation = parseFloat($('.total-estimation').html()) || 0;
            var total_actual = parseFloat($('.total-actual').html()) || 0;
            var total_sack = parseInt($('.total-sack').html());
            var scntDiv = $('.table-body');
            var i = $('.table-body tr').length;
            var loop = 0;
            $('.add-first-row').attr('title', 'Anda harus pilih Berat Sak terlebih dahulu');
            $('.print-all-row').attr('disabled', 'disabled').attr('title',
                'Anda harus pilih beberapa label terlebih dahulu');
            /* $('.save-all-row').attr('title', 'Anda harus mengisi dan print beberapa label terlebih dahulu'); */
            /* $(".sak-select").addClass('is-invalid'); */
            /* $('.reset-all-row').attr('disabled','disabled'); */
            if (i = 0 || i < 0) {
                $('.print-all-row').hide();
                $('.save-all-row').hide();
            } else {
                $('.print-all-row').show();
                $('.save-all-row').show();
            }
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
                $('#check-' + idx).on('click', function() {
                    if ($('#check-' + idx).length == $('#check-' + idx + ':checked').length) {
                        $('.check-all').prop('checked', true);
                        $('.print-all-row').removeAttr('disabled', 'disabled');
                    } else {
                        $('.check-all').prop('checked', false);
                        $('.print-all-row').attr('disabled', 'disabled');
                    }
                });
                $('.sak-select').on('change', function() {
                    $('#berat-sak-' + idx).val($('.sak-select').val());
                    $('#berat-netto-' + idx).val(total_netto);
                    $('.add-first-row').removeAttr('disabled', 'disabled').removeAttr('title',
                        'Anda harus pilih Berat Sak terlebih dahulu');
                    $('.sak-select').attr('disabled', 'disabled');
                    $(".sak-select").removeClass('is-invalid').addClass('is-valid');
                    $('.reset-all-row').removeAttr('disabled', 'disabled');
                });
                $('#berat-bruto-' + idx).on('click', function() {
                    $(this).select();
                });
                $('#berat-bruto-' + idx).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#berat-bruto-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#berat-bruto-' + idx).val().length < 1) {
                            $('#berat-bruto-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false
                    $('#berat-bruto-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#berat-bruto-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#berat-netto-' + idx).val(total_netto);
                    if ($('#berat-bruto-' + idx).val() == 0) {
                        $('#print-button-' + idx).addClass('disabled').attr('disabled', 'disabled')
                            .html(
                                '<em class="icon ni ni-printer-fill"></em>');
                    } else {
                        $('#print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                                'disabled')
                            .html('<em class="icon ni ni-printer-fill"></em>');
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
                $('#print-button-' + idx).on('click', function(e) {
                    e.preventDefault();
                    var id = $(this).closest('tr').find('#loop-delete').val();
                    var url_printed =
                        '{{ route('save-print-label', ['id' => $dataLabel->id, ':sid']) }}';
                    url_printed = url_printed.replace(':sid', id);
                    var url_printing =
                        '{{ route('print-label', ['id' => $dataLabel->id, ':sid']) }}';
                    url_printing = url_printing.replace(':sid', id);
                    $.ajax({
                        url: url_printed,
                        type: 'GET',
                        enctype: 'multipart/form-data',
                        data: {
                            berat_bruto: berat_bruto,
                            berat_sak: berat_sak,
                            berat_netto: total_netto
                        },
                        dataType: 'json',
                        async: false,
                        success: function(response) {
                            centeredPopup(url_printing, 'myWindow', '1024', '600',
                                'yes');
                            $('#berat-bruto-' + idx).attr('readonly', 'readonly');
                            if (i = 0 || i < 0) {
                                $('.print-all-row').hide();
                                $('.save-all-row').hide();
                            } else {
                                $('.print-all-row').show();
                                $('.save-all-row').show();
                            }
                        },
                        error: function(xhr, status, error) {}
                    });
                    $('#berat-bruto-' + idx).attr('readonly', 'readonly');
                    $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                    if ($(this).closest('.printed').html() ==
                        '<em class="icon ni ni-printer-fill"></em>') {
                        $('.add-first-row').attr('disabled', 'disabled');
                        $('.save-all-row').attr('disabled', 'disabled').attr('title',
                            'Anda harus mengisi dan print beberapa label terlebih dahulu');
                    } else {
                        $('.add-first-row').removeAttr('disabled', 'disabled');
                        $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                            'Anda harus mengisi dan print beberapa label terlebih dahulu');
                    }
                });
                $('.total-actual').html(all_netto);
                if (total_estimation > all_netto) {
                    $('.total-actual').addClass('text-danger').removeClass('text-dark');
                } else {
                    $('.total-actual').removeClass('text-danger').addClass('text-dark');
                }
            });
            $('.add-first-row').on('click', function() {
                /* if(i = 0 || i < 0) {
                    $('.print-all-row').hide();
                    $('.save-all-row').hide();
                }
                else {
                    $('.print-all-row').show();
                    $('.save-all-row').show();
                } */
                var id = $('.table-body tr:last').data('id');
                var idp = id + 1;
                if ((!id) || (id == null) || (id = 0)) {
                    $('#berat-sak-' + i).val($('.sak-select').val());
                    total_sack = total_sack + 1;
                    $('.total-sack').html(total_sack);
                    $('.add-first-row').attr('disabled', 'disabled');
                    $(".sak-select").removeClass('is-invalid').addClass('is-valid');
                    scntDiv.append(`
                <tr data-id="` + i + `">
                    <td style="width: 5px;">
                        <div class="custom-control custom-control-sm custom-checkbox">
                            <input data-idx="` + i + `" id="check-` + i + `" name="label[` + i + `][check]" type="checkbox"
                                class="check-` + i + ` checker custom-control-input">
                            <label class="custom-control-label" for="check-` + i + `"></label>
                        </div>
                    </td>
                    <td><b id="number-` + i + `">` + i + `</b> <input type="text" id="loop-delete" class="loop-delete" name="i-delete"
                            value="` + i + `" hidden></td>
                    <td>
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <input data-idx="` + i + `" id="berat-bruto-` + i + `" name="label[` + i + `][berat_bruto]" type="number"
                                    class="form-control form-control-xl form-control-outlined" placeholder="0">
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <input data-idx="` + i + `" id="berat-sak-` + i + `" name="label[` + i + `][berat_sak]" type="number"
                                    class="form-control form-control-xl form-control-outlined" readonly placeholder="0">
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <input data-idx="` + i + `" id="berat-netto-` + i + `" name="label[` + i + `][berat_netto]" type="number"
                                    class="form-control form-control-xl form-control-outlined" readonly placeholder="0">
                            </div>
                        </div>
                    </td>
                    <td>
                        <a data-idx="` + i + `" id="print-button-` + i + `" class="text-light printed btn btn-primary  disabled"
                            disabled="disabled"><em class="icon ni ni-printer-fill"></em></a>
                            <a class="delete-row btn btn-danger text-white"><em class="icon ni ni-undo"></em></a>
                    </td>
                </tr>
                `);
                    i++;
                    $('.save-all-row').attr('disabled', 'disabled');
                } else {
                    $('#berat-sak-' + idp).val($('.sak-select').val());
                    total_sack = total_sack + 1;
                    $('.total-sack').html(total_sack);
                    $('.add-first-row').attr('disabled', 'disabled');
                    $(".sak-select").removeClass('is-invalid').addClass('is-valid');
                    scntDiv.append(`
                <tr data-id="` + idp + `">
                    <td style="width: 5px;">
                        <div class="custom-control custom-control-sm custom-checkbox">
                            <input data-idx="` + idp + `" id="check-` + idp + `" name="label[` + idp + `][check]" type="checkbox"
                                class="check-` + idp + ` checker custom-control-input">
                            <label class="custom-control-label" for="check-` + idp + `"></label>
                        </div>
                    </td>
                    <td><b id="number-` + idp + `">` + idp + `</b> <input type="text" id="loop-delete" class="loop-delete" name="loop-delete"
                            value="` + idp + `" hidden></td>
                    <td>
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <input data-idx="` + idp + `" id="berat-bruto-` + idp + `" name="label[` + idp + `][berat_bruto]" type="number"
                                    class="form-control form-control-xl form-control-outlined" placeholder="0">
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <input data-idx="` + idp + `" id="berat-sak-` + idp + `" name="label[` + idp + `][berat_sak]" type="number"
                                    class="form-control form-control-xl form-control-outlined" readonly placeholder="0">
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <input data-idx="` + idp + `" id="berat-netto-` + idp + `" name="label[` + idp + `][berat_netto]" type="number"
                                    class="form-control form-control-xl form-control-outlined" readonly placeholder="0">
                            </div>
                        </div>
                    </td>
                    <td>
                        <a data-idx="` + idp + `" id="print-button-` + idp + `" class="text-light printed btn btn-primary text-white disabled"
                            disabled="disabled"><em class="icon ni ni-printer-fill"></em></a>
                        <a class="delete-row btn btn-danger text-white"><em class="icon ni ni-undo"></em></a>
                    </td>
                </tr>
                `);
                    idp++;
                    $('.save-all-row').attr('disabled', 'disabled');
                }
                return false;
            });
            $(document).on('click', '.delete-row', function() {
                var id = $(this).closest('tr').data('id');
                var netto_before = parseFloat($('.total-actual').html()) || 0;
                var berat_netto = $('#berat-netto-' + id).val();
                var berat_netto_delete = netto_before - berat_netto;
                total_sack = total_sack - 1;
                var url_delete = "{{ route('hapus-detail-label', ['id' => $dataLabel->id, ':sid']) }}";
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
                        if (i = 0 || i < 0) {
                            $('.print-all-row').hide();
                            $('.save-all-row').hide();
                        } else {
                            $('.print-all-row').show();
                            $('.save-all-row').show();
                        }
                    },
                    error: function(xhr, status, error) {}
                });
                $('.total-sack').html(total_sack);
                $('.total-actual').html(berat_netto_delete);
                if (id > 1) {
                    $(this).closest('tr').remove();
                    $(this).parent().parent().remove();
                    i--;
                }
                $('.add-first-row').removeAttr('disabled', 'disabled');
<<<<<<< HEAD
                $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                    'Anda harus mengisi dan print beberapa label terlebih dahulu');
            }
            if(i = 0 || i < 0) {
                $('.print-all-row').hide();
                $('.save-all-row').hide();
            }
            else {
                $('.print-all-row').show();
                $('.save-all-row').show();
            }
        });
        /* $('.print-all-row') */$(document).on('click', '.print-all-row', function() {
            /* var idx = $('.checker').data('idx');
            var idxmax = 0;
            $(".table-body tr td input[data-idx]").each(function() {
                var value = $(this).data("idx");
                idxmax = idxmax < value ? value : idxmax;
            });
            var berat_bruto = parseFloat($('#berat-bruto-' + idx).val()) || 0;
            var berat_sak = parseFloat($('#berat-sak-' + idx).val()) || 0;
            var berat_netto = parseFloat($('#berat-netto-' + idx).val()) || 0; */
            var checksackdata = [];
            $('.checker:checked').each(function(){
                checksackdata.push($('.checker').data('idx'));
            });
            var url_print_all = "{{ route('print-semua-label', ['id' => $dataLabel->id]) }}";
            var id = '{{$dataLabel->id}}';
            /* $.ajax({
                url: url_print_all,
                type: 'GET',
                enctype: 'multipart/form-data',
                data: {
                    id_label: id,
                    'check': checksackdata,
                    'berat_bruto': berat_bruto,
                    'berat_sak':berat_sak,
                    'berat_netto':berat_netto
                },
                dataType: 'json',
                async: true,
                success: function(data) {
                    centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                },
                error: function(xhr, status, error) {}
            }); */
            $.get(url_print_all,
            {
                id_label: id,
                'check': checksackdata
            },
            function(data) {
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
            });
            /* console.log(berat_bruto); */
        });
        $('.check-all').on('click', function () {
            var checkAll = $('.check-all').prop('checked');
            if (checkAll) {
                $('.checker').prop('checked', true);
                $('.print-all-row').removeAttr('disabled','disabled');
            } else {
                $('.checker').prop('checked', false);
                $('.print-all-row').attr('disabled','disabled');
            }
        });
        $('.checker').on('click', function(){
            if($('.checker').length == $('.checker:checked').length) {
                $('.check-all').prop('checked', true);
                $('.print-all-row').removeAttr('disabled','disabled');
            } else {
                $('.check-all').prop('checked', false);
                $('.print-all-row').attr('disabled','disabled');
            }
        });
    })/* .on('keyup', function() {
        console.log((this).val());
    }) */;
=======
                return false;
            });
            $('.reset-all-row').on('click', function() {
                // Add Sweet Alert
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
                        // statement delete record to database

                        let timerInterval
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
                            /* Read more about handling dismissals below */
                            if (result.dismiss === Swal.DismissReason.timer) {
                                console.log('Reset all row')
                                var url_delete_all =
                                    "{{ route('hapus-semua-detail-label', ['id' => $dataLabel->id]) }}";
                                var id = {{ $dataLabel->id }};
                                $.ajax({
                                    url: url_delete_all,
                                    type: 'GET',
                                    enctype: 'multipart/form-data',
                                    data: {
                                        id_label: id
                                    },
                                    dataType: 'json',
                                    async: false,
                                    success: function(data) {
                                        if (i = 0 || i < 0) {
                                            $('.print-all-row').hide();
                                            $('.save-all-row').hide();
                                        } else {
                                            $('.print-all-row').show();
                                            $('.save-all-row').show();
                                        }
                                    },
                                    error: function(xhr, status, error) {}
                                });
                                $('.table-body tr').remove();
                                $('.total-actual').html(0);
                                $('.total-sack').html(0);
                                $('.sak-select').removeAttr('disabled', 'disabled')
                                    .addClass('is-invalid')
                                    .removeClass(
                                        'is-valid');
                                $('.add-first-row').attr('disabled', 'disabled');
                                $('.save-all-row').attr('disabled', 'disabled');
                                Swal.fire(
                                    'Deleted!',
                                    'Seluruh sak berhasil di reset.',
                                    'success'
                                )
                            }
                        })



                    }
                })

            });
            $('.printed').on('click', function(e) {
                e.preventDefault();
                var id = $(this).closest('tr').find('#loop-delete').val();
                var url_printing = '{{ route('print-label', ['id' => $dataLabel->id, ':sid']) }}';
                url_printing = url_printing.replace(':sid', id);
                centeredPopup(url_printing, 'myWindow', '1024', '600', 'yes');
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
                if (i = 0 || i < 0) {
                    $('.print-all-row').hide();
                    $('.save-all-row').hide();
                } else {
                    $('.print-all-row').show();
                    $('.save-all-row').show();
                }
            });
            $('.print-all-row').on('click', function() {
                var checkSackData = [];
                $('.checker:checked').each(function() {
                    checkSackData.push($(this).data('idx'));
                });
                var url_print_all = "{{ route('print-semua-label', ['id' => $dataLabel->id]) }}";
                $.ajax({
                    url: url_print_all,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        'id_label': '{{ $dataLabel->id }}',
                        'label': checkSackData
                    },
                    dataType: 'json',
                    async: false,
                    success: function(data) {
                        centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                    },
                    error: function(xhr, status, error) {}
                });
                console.log($.ajax);
            });
            $('.check-all').on('click', function() {
                var checkAll = $('.check-all').prop('checked');
                if (checkAll) {
                    $('.checker').prop('checked', true);
                    $('.print-all-row').removeAttr('disabled', 'disabled');
                } else {
                    $('.checker').prop('checked', false);
                    $('.print-all-row').attr('disabled', 'disabled');
                }
            });
            $('.checker').on('click', function() {
                if ($('.checker').length == $('.checker:checked').length) {
                    $('.check-all').prop('checked', true);
                    $('.print-all-row').removeAttr('disabled', 'disabled');
                } else {
                    $('.check-all').prop('checked', false);
                    $('.print-all-row').attr('disabled', 'disabled');
                }
            });
        });
>>>>>>> f643021276d73c4b7fae037fc670385b12d7de3e
    </script>
@endsection
