@extends('layouts.app')

@section('title-page')
    Cracking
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
                                            <a href="{{ route('pre-cracking', ['id' => $dataCracking->id, 'sid' => $dataCracking->id_label]) }}">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Cracking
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
                                @error('email')
                                <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Error!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Berhasil!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Perhatian!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('info'))
                                <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Info!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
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
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataCracking->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataCracking->kode_bahan_baku }} - {{ $dataCracking->nama_bahan_baku }}
                                                                </h5>
                                                                <p class="card-text"><em class="icon ni ni-user-alt mr-2"></em>{{ $dataCracking->kode_supplier }} -
                                                                    {{ $dataCracking->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">
                                                                        @if (empty($countTotalCracking))
                                                                        0
                                                                        @else
                                                                        {{ $countTotalCracking }}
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
                                                                    <em class="icon ni ni-user-alt mr-2"></em>{{ $dataCracking->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s',
                                                                    strtotime($dataCracking->created_at)) }}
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
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab"
                                                            href="#tabItem1">Bersih</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#tabItem2">Kusam</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tabItem1">
                                                        <p class="form-label text-danger blink">
                                                            <span class="iconify mr-1"
                                                                data-icon="clarity:warning-standard-solid"
                                                                data-width="20"></span>
                                                            Klik disini, untuk memulai scan label!
                                                        </p>
                                                        <div class="row">
                                                            <div class="form-group col-10">
                                                                <input type="text" name="searchbarcode"
                                                                    id="searchbarcode"
                                                                    class="searchbarcode form-control form-control-xl form-control-outlined outlined"
                                                                    placeholder="Klik disini, untuk melakukan scan label">
                                                            </div>
                                                            <button type="button"
                                                                class="save-all-row btn btn-primary mb-4 col-2"
                                                                style="font-size: 1.2em">
                                                                <em class="icon ni ni-chevron-right-fill-c"></em>
                                                                <span>Simpan</span>
                                                            </button>
                                                        </div>
                                                        <form action="">
                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Barcode</th>
                                                                        <th>Berat Bruto (Kg)</th>
                                                                        <th>Berat Sak (Kg)</th>
                                                                        <th>Berat Bruto (Setelah Cracking = Kg)</th>
                                                                        <th>Berat Netto (Setelah Cracking = Kg)</th>
                                                                        <th>Susut (Kg)</th>
                                                                        <th>Print</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td>X.CL.FRD.001/1/0</td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0.35" disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0.2" value="0.2"
                                                                                    disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="25.0">
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0" value="0"
                                                                                    disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0" disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <a class="printed btn-block btn btn-xl btn-primary text-white">
                                                                                <em class="icon ni ni-printer"></em>
                                                                            </a>
                                                                        </td>
                                                                        <td>
                                                                            <a
                                                                                class="reset-selected-row btn-block btn btn-xl btn-danger text-white">
                                                                                <em class="icon ni ni-undo"></em>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </form>
                                                    </div>
                                                    <div class="tab-pane" id="tabItem2">
                                                        <p class="form-label text-danger blink">
                                                            <span class="iconify mr-1"
                                                                data-icon="clarity:warning-standard-solid"
                                                                data-width="20"></span>
                                                            Klik disini, untuk memulai scan label!
                                                        </p>
                                                        <div class="row">
                                                            <div class="form-group col-10">
                                                                <input type="text" name="searchbarcode"
                                                                    id="searchbarcode"
                                                                    class="searchbarcode form-control form-control-xl form-control-outlined outlined"
                                                                    placeholder="Klik disini, untuk melakukan scan label">
                                                            </div>
                                                            <button type="button"
                                                                class="save-all-row btn btn-primary mb-4 col-2"
                                                                style="font-size: 1.2em">
                                                                <em class="icon ni ni-chevron-right-fill-c"></em>
                                                                <span>Simpan</span>
                                                            </button>
                                                        </div>
                                                        <form action="">

                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Barcode</th>
                                                                        <th>Berat Bruto (Kg)</th>
                                                                        <th>Berat Sak (Kg)</th>
                                                                        <th>Berat Bruto (Setelah Cracking = Kg)</th>
                                                                        <th>Berat Netto (Setelah Cracking = Kg)</th>
                                                                        <th>Susut (Kg)</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td>X.CL.FRD.001/1/1</td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0.35" disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0.2" value="0.2"
                                                                                    disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="25.0">
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0" value="0"
                                                                                    disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control form-control-xl form-control-outlined"
                                                                                    placeholder="0" disabled>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <a class="printed btn-block btn btn-xl btn-primary text-white">
                                                                                <em class="icon ni ni-edit"></em>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </form>
                                                    </div>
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

    <div class="modal fade" tabindex="-1" id="modal-add" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambahkan Foto</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">
                        <div class="form-group">
                            <input type="file" class="dropify" data-height="250">
                        </div>
                        <div class="form-group">
                            <video autoplay></video>
                            <canvas class="d-none"></canvas>
                            <div class="video-options">
                                <select name="" id="" class="custom-select">
                                    <option value="">Select camera</option>
                                </select>
                            </div>
                            <img class="screenshot-image d-none" alt="">
                            <div class="controls">
                                <button class="btn btn-danger play" title="Play"><i
                                        data-feather="play-circle"></i></button>
                                <button class="btn btn-info pause d-none" title="Pause"><i
                                        data-feather="pause"></i></button>
                                <button class="btn btn-outline-success screenshot d-none" title="ScreenShot"><i
                                        data-feather="image"></i></button>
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

    <div class="modal fade" tabindex="-1" id="add-karung" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Karung</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">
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
    </div>
@endsection

@section('script')
{{-- <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
<script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script> --}}
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript">
    window.onload = function() {
        document.getElementById("searchbarcode").focus();
    }
    $(document).ready(function(){
        $(document).on('click','.save-all-row', function() {
            var url_save_all = '{{ route('share-line', ['success' => 'Simpan Cracking berhasil. Mohon isi data Share Line.']) }}';
            window.location.href = url_save_all;
        });
    });
</script>
@endsection
