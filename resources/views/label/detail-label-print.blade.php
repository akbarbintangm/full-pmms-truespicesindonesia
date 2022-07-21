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
    <style>
        .screenshot-image {
            width: 150px;
            height: 90px;
            border-radius: 4px;
            border: 2px solid whitesmoke;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
            position: absolute;
            bottom: 5px;
            left: 10px;
            background: white;
        }

        .display-cover {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 70%;
            margin: 5% auto;
            position: relative;
        }

        video {
            //margin: 5% auto;
            width: 100%;
            background: rgba(0, 0, 0, 0.2);
        }

        .video-options {
            position: absolute;
            left: 20px;
            top: 30px;
        }

        .controls {
            position: absolute;
            right: 20px;
            top: 20px;
            display: flex;
        }

        .controls>button {
            width: 45px;
            height: 45px;
            text-align: center;
            border-radius: 100%;
            margin: 0 6px;
            background: transparent;

            &:hover {
                svg {
                    color: white !important;
                }
            }
        }

        @media (min-width: 300px) and (max-width: 400px) {
            .controls {
                flex-direction: column;

                button {
                    margin: 5px 0 !important;
                }
            }
        }

        .controls>button>svg {
            height: 20px;
            width: 18px;
            text-align: center;
            margin: 0 auto;
            padding: 0;
        }

        .controls button:nth-child(1) {
            border: 2px solid #D2002E;

            svg {
                color: #D2002E;
            }
        }

        .controls button:nth-child(2) {
            border: 2px solid #008496;

            svg {
                color: #008496;
            }
        }

        .controls button:nth-child(3) {
            border: 2px solid #00B541;

            svg {
                color: #00B541;
            }
        }

        .controls>button {
            width: 45px;
            height: 45px;
            text-align: center;
            border-radius: 100%;
            margin: 0 6px;
            background: transparent;

            &:hover {
                svg {
                    color: white;
                }
            }
        }
    </style>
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
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataLabel->kode_bahan_baku }} -
                                                                    {{ $dataLabel->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataLabel->kode_supplier }}
                                                                    - {{ $dataLabel->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung : {{ $countTotalDetailLabel }} Bag</h5>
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
                                                                                {{ $dataLabel->berat_estimasi }}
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
                                                                            <div class="amount text-dark">{{ $countTotalWeightEstimation }}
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
                                                                    <div class="col-xl-8">
                                                                        <div class="form-control-wrap">
                                                                            <label for=""><span class="iconify mr-1"
                                                                                    data-icon="healthicons:weight-outline"></span>Berat
                                                                                Sak (Kg)</label>
                                                                            <div class="form-control-select">
                                                                                <select class="form-control" id="sakSelect">
                                                                                    <option value="default_option" disabled>
                                                                                        - Berat Sak (Kg) -</option>
                                                                                    <option value="0.2">0.2 Kg</option>
                                                                                    <option value="0.5">0.5 Kg</option>
                                                                                    <option value="1.0">1.0 Kg</option>
                                                                                </select>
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
                                                <div class="text-right">
                                                    <a href="#" class="btn btn-primary mb-3 text-right"><em
                                                            class="icon ni ni-printer"></em><span>Print Label</span>
                                                    </a>
                                                    <a href="{{ route('transfer-produksi') }}"
                                                        class="btn btn-secondary mb-3 text-right"><em
                                                            class="icon ni ni-chevron-right-fill-c"></em><span>Simpan</span>
                                                    </a>
                                                </div>
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <div
                                                                    class="custom-control custom-control-sm custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input"
                                                                        id="checkall">
                                                                    <label class="custom-control-label"
                                                                        for="checkall"></label>
                                                                </div>
                                                            </th>
                                                            <th>No. Bag</th>
                                                            <th>Berat Bruto (Kg)</th>
                                                            <th>Berat Sak (Kg)</th>
                                                            <th>Berat Netto (Kg)</th>
                                                            <th>Aksi</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($dataDetailLabel as $dataDetailLabel)
                                                            <tr>
                                                                {{-- <form action="{{ route('print-label-kosong', ['id' => $dataDetailLabel->id_label, 'sid' => $dataDetailLabel->no_bagian]) }}" onsubmit="centeredPopup(this.action,'myWindow','1024','600','yes');return false" method="GET" id="updateBagian{{ $dataDetailLabel->no_bagian }}" enctype="multipart/form-data">
                                                                    @csrf --}}
                                                                    <td style="width: 5px;">
                                                                        <div
                                                                            class="custom-control custom-control-sm custom-checkbox">
                                                                            <input type="checkbox"
                                                                                class="custom-control-input" id="check1">
                                                                            <label class="custom-control-label"
                                                                                for="check1"></label>
                                                                        </div>
                                                                    </td>
                                                                    <td>{{ $dataDetailLabel->no_bagian }}</td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <input name="berat_bruto" type="number"
                                                                                    class="form-control form-control-xl form-control-outlined"
                                                                                    id="outlined-xl" disabled placeholder="0" value="{{ $dataDetailLabel->berat_bruto }}">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <input name="berat_sak" type="number"
                                                                                    class="form-control form-control-xl form-control-outlined"
                                                                                    id="valSak" disabled placeholder="0" value="{{ $dataDetailLabel->berat_sak }}">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <input name="berat_netto" type="number"
                                                                                    class="form-control form-control-xl form-control-outlined"
                                                                                    id="outlined-xl" disabled placeholder="0" value="{{ $dataDetailLabel->berat_netto }}">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @if(($dataDetailLabel->label_detail == NULL) || ($dataDetailLabel->label_detail_barcode == NULL))
                                                                            {{-- <button type="submit" class="btn btn-primary mb-3 text-right"><em class="icon ni ni-printer-fill"></em></button> --}}
                                                                            <a href="{{ route('print-label-kosong', ['id' => $dataDetailLabel->id_label, 'sid' => $dataDetailLabel->no_bagian]) }}"
                                                                                onclick="centeredPopup(this.href,'myWindow','1024','600','yes');return false"
                                                                                class="btn btn-primary mb-3 text-right"><em class="icon ni ni-printer-fill"></em>
                                                                            </a>
                                                                        @else
                                                                            <a href="{{ route('print-label', ['id' => $dataDetailLabel->id_label, 'sid' => $dataDetailLabel->no_bagian]) }}"
                                                                                onclick="centeredPopup(this.href,'myWindow','1024','600','yes');return false"
                                                                                class="btn btn-primary mb-3 text-right"><em class="icon ni ni-printer-fill"></em>
                                                                            </a>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <a href="#" target="_blank"
                                                                            class="btn btn-danger mb-3 text-right"><em
                                                                                class="icon ni ni-cross"></em>
                                                                        </a>
                                                                    </td>
                                                                {{-- </form> --}}
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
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

    <div class="modal fade" tabindex="-1" id="add-photo">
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
    </div>

    <div class="modal fade" tabindex="-1" id="live-camera">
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
    </div>

    <div class="modal fade" tabindex="-1" id="modal-view">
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
    </div>
@endsection

@section('script')
    <script>
        var popupWindow = null;

        function centeredPopup(url, winName, w, h, scroll) {
            LeftPosition = (screen.width) ? (screen.width - w) / 2 : 0;
            TopPosition = (screen.height) ? (screen.height - h) / 2 : 0;
            settings =
                'height=' + h + ',width=' + w + ',top=' + TopPosition + ',left=' + LeftPosition + ',scrollbars=' + scroll +
                ',resizable'
            popupWindow = window.open(url, winName, settings)
        }
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <script>
        $('#sakSelect').change(function() {
            $('#valSak').val($(this).val());
            $('#valSak1').val($(this).val());
            $('#valSak2').val($(this).val());
        });
    </script>
@endsection
