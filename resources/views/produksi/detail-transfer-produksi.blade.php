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
@section('label-jadi-menu-item')
@endsection
@section('label-reject-menu-item')
@endsection

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection
@section('bahan-baku-report-menu-item')
@endsection
@section('bahan-baku-summary-menu-item')
@endsection
@section('bahan-baku-rekap-menu-item')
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
                                            <a href="/label-print"><em class="icon ni ni-chevron-left-c mr-3"></em></a>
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
                                                        <em class="icon ni ni-scan mr-2"></em>X.CL.FRD.001
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">CL - Cloves</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>FRD - Ferdy
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total : 0 Karung</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <div class="row">
                                                                    <div class="col-xl-8">
                                                                        <div class="form-control-wrap">
                                                                            <select
                                                                                class="form-select form-control form-control-lg"
                                                                                data-search="on">
                                                                                <option value="default_option" disabled>-
                                                                                    Berat Sak (Kg) -</option>
                                                                                <option value="x">0.2 Kg</option>
                                                                                <option value="x">0.5 Kg</option>
                                                                                <option value="x">1 Kg</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-4">
                                                                        <div class="form-group">
                                                                            <button type="submit"
                                                                                class="btn btn-primary">Set</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em class="icon ni ni-user-alt mr-2"></em>Elfath<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y - g:i A') }}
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
                                                <form action="">
                                                    <div class="text-right">
                                                        <a href="/transfer-produksi"
                                                            class="btn btn-primary mb-3 text-right"><em
                                                                class="icon ni ni-chevron-right-fill-c"></em><span>Simpan</span>
                                                        </a>
                                                    </div>
                                                    <table class="datatable-init table">
                                                        <thead>
                                                            <tr>
                                                                <th>No. Urut Sak</th>
                                                                <th>Berat Bruto (Kg)</th>
                                                                <th>Berat Sak (Kg)</th>
                                                                <th>Berat Bersih (Kg)</th>
                                                                <th>Berat Netto Bahan Baku (Kg)</th>
                                                                <th>Susut (Kg)</th>
                                                                <th>Foto</th>
                                                                <th colspan="2">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>001</td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="Berat Bruto (Kg)">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="0.2" value="0.2" disabled>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="0" value="0" disabled>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="25.0" disabled>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="0" disabled>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <button class="btn btn-primary" data-toggle="modal"
                                                                        data-target="#modal-add">
                                                                        <em class="icon ni ni-camera"></em>
                                                                    </button>
                                                                </td>
                                                                <td>
                                                                    <button class="btn btn-secondary">
                                                                        <em class="icon ni ni-plus"></em>
                                                                    </button>
                                                                </td>
                                                                <td><button class="btn btn-danger">
                                                                        <em class="icon ni ni-cross"></em>
                                                                    </button></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </form>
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
                            <button class="btn btn-danger play" title="Play"><i data-feather="play-circle"></i></button>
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

@section('script')
    <script>
        $('.dropify').dropify();
    </script>
    <script>
        feather.replace();

        const controls = document.querySelector('.controls');
        const cameraOptions = document.querySelector('.video-options>select');
        const video = document.querySelector('video');
        const canvas = document.querySelector('canvas');
        const screenshotImage = document.querySelector('img');
        const buttons = [...controls.querySelectorAll('button')];
        let streamStarted = false;

        const [play, pause, screenshot] = buttons;

        const constraints = {
            video: {
                width: {
                    min: 1280,
                    ideal: 1920,
                    max: 2560,
                },
                height: {
                    min: 720,
                    ideal: 1080,
                    max: 1440
                },
            }
        };

        cameraOptions.onchange = () => {
            const updatedConstraints = {
                ...constraints,
                deviceId: {
                    exact: cameraOptions.value
                }
            };

            startStream(updatedConstraints);
        };

        play.onclick = () => {
            if (streamStarted) {
                video.play();
                play.classList.add('d-none');
                pause.classList.remove('d-none');
                return;
            }
            if ('mediaDevices' in navigator && navigator.mediaDevices.getUserMedia) {
                const updatedConstraints = {
                    ...constraints,
                    deviceId: {
                        exact: cameraOptions.value
                    }
                };
                startStream(updatedConstraints);
            }
        };

        const pauseStream = () => {
            video.pause();
            play.classList.remove('d-none');
            pause.classList.add('d-none');
        };

        const doScreenshot = () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            screenshotImage.src = canvas.toDataURL('image/webp');
            screenshotImage.classList.remove('d-none');
        };

        pause.onclick = pauseStream;
        screenshot.onclick = doScreenshot;

        const startStream = async (constraints) => {
            const stream = await navigator.mediaDevices.getUserMedia(constraints);
            handleStream(stream);
        };


        const handleStream = (stream) => {
            video.srcObject = stream;
            play.classList.add('d-none');
            pause.classList.remove('d-none');
            screenshot.classList.remove('d-none');

        };


        const getCameraSelection = async () => {
            const devices = await navigator.mediaDevices.enumerateDevices();
            const videoDevices = devices.filter(device => device.kind === 'videoinput');
            const options = videoDevices.map(videoDevice => {
                return `<option value="${videoDevice.deviceId}">${videoDevice.label}</option>`;
            });
            cameraOptions.innerHTML = options.join('');
        };

        getCameraSelection();
    </script>
@endsection
