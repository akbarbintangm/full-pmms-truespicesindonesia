@extends('layouts.app')

@section('title-page')
    Metal Detector [ P/1 ]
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
                                            <a href="{{ route('metal-detector') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Metal Detector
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
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>P/1
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                <h5 class="card-title">NMSA - Nutmeg In Shell A</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>CTA - Cyntia
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 text-right">
                                                                <h5 class="card-title">Total :
                                                                    <b class="total-sack">0</b> Karung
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
                                                            <p class="card-text text-right my-1">
                                                                <em class="icon ni ni-user-alt mr-2"></em>Administrator
                                                                <br><em
                                                                    class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s') }}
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
                                                            <small class="text-secondary"><em
                                                                    class="icon ni ni-bullet-fill mr-1"></em> Scan
                                                                <strong>Label Barcode</strong> di field input dibawah
                                                                ini.</small>
                                                            <div class="row">
                                                                <div class="col-lg-10">
                                                                    <input type="text" class="form-control my-3">
                                                                </div>
                                                                <div class="col-lg-2 mt-2">
                                                                    <button class="btn btn-secondary btn-lg btn-block"><i
                                                                            class="ni ni-scan"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive-xl">
                                                <table class="table w-100">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <div
                                                                    class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" type="checkbox"
                                                                        class="custom-control-input check-all form-control"
                                                                        id="check-all">
                                                                    <label class="custom-control-label"
                                                                        for="check-all"></label>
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
                                                    <tbody class="table-body">
                                                        <tr>
                                                            <td>
                                                                <div
                                                                    class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" type="checkbox"
                                                                        class="custom-control-input check-all form-control"
                                                                        id="check-all">
                                                                    <label class="custom-control-label"
                                                                        for="check-all"></label>
                                                                </div>
                                                            </td>
                                                            <td class="wrap">Y.NMSA/BLABALABAL/LUPAURUTANKODENYA</td>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-lg-12 mb-1 text-center">
                                                                        <strong>21 Kg</strong>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <select name="status_final"
                                                                                    class="select-status select-status-'.$newKey.' form-control form-control-lg"
                                                                                    id="select-status-'.$newKey.'">
                                                                                    <option selected disabled>- Pilih Status
                                                                                        -</option>
                                                                                    <option value="1">Lolos</option>
                                                                                    <option value="0">Tidak Lolos
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-lg-12 mb-1 text-center">
                                                                        <strong>0.1 Kg</strong>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <select name="status_final"
                                                                                    class="select-status select-status-'.$newKey.' form-control form-control-lg"
                                                                                    id="select-status-'.$newKey.'">
                                                                                    <option selected disabled>- Pilih Status
                                                                                        -</option>
                                                                                    <option value="1">Lolos</option>
                                                                                    <option value="0">Tidak Lolos
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-success">Metal Detector</span>
                                                            </td>
                                                            <td><button class="btn btn-primary btn-lg"><i class="ni ni-check"></i></button></td>
                                                            <td><button class="btn btn-danger btn-lg"><i class="ni ni-undo"></i></button></td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div
                                                                    class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" type="checkbox"
                                                                        class="custom-control-input check-all form-control"
                                                                        id="check-all">
                                                                    <label class="custom-control-label"
                                                                        for="check-all"></label>
                                                                </div>
                                                            </td>
                                                            <td class="wrap">Y.NMSA/BLABALABAL/LUPAURUTANKODENYA</td>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-lg-12 mb-1 text-center">
                                                                        <strong>21 Kg</strong>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <select name="status_final"
                                                                                    class="select-status select-status-'.$newKey.' form-control form-control-lg"
                                                                                    id="select-status-'.$newKey.'">
                                                                                    <option selected disabled>- Pilih Status
                                                                                        -</option>
                                                                                    <option value="1">Lolos</option>
                                                                                    <option value="0">Tidak Lolos
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-lg-12 mb-1 text-center">
                                                                        <strong>0.1 Kg</strong>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <div class="form-control-wrap">
                                                                                <select name="status_final"
                                                                                    class="select-status select-status-'.$newKey.' form-control form-control-lg"
                                                                                    id="select-status-'.$newKey.'">
                                                                                    <option selected disabled>- Pilih Status
                                                                                        -</option>
                                                                                    <option value="1">Lolos</option>
                                                                                    <option value="0">Tidak Lolos
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-success">Metal Detector</span>
                                                            </td>
                                                            <td><button class="btn btn-primary btn-lg"><i class="ni ni-check"></i></button></td>
                                                            <td><button class="btn btn-danger btn-lg"><i class="ni ni-undo"></i></button></td>
                                                        </tr>
                                                    </tbody>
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.table').DataTable( {
                rowsGroup: [2, 3]
            });
        });
    </script>
@endsection
