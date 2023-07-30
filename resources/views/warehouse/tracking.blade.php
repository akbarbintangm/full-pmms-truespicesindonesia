@extends('layouts.app')

@section('title-page')
    Tracking Label (Y)
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('wip-menu-item')
    active current-page
@endsection
@section('wip-menu-content')
    menu-active
@endsection
@section('wip-menu')
    active
@endsection
@section('wip-data-menu-item')
@endsection
@section('tl-menu-item')
    active current-page
@endsection

@section('meta-link')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/datetime/1.3.0/css/dataTables.dateTime.min.css" rel="stylesheet">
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
                                        <h3 class="nk-block-title page-title">Data Tracking Label (Y)</h3>
                                        <div class="nk-block-des text-soft">
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"
                                                href="#"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown" href="#"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                            <button data-target="#print-tracking" data-toggle="modal"
                                                                class="btn btn-danger"><em
                                                                    class="icon-copy ni ni-file-pdf mr-1"></em> Print
                                                                PDF</button>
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
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Label (Y)</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount">{{ count($tracking_status) }} Label</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrders"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner table-responsive-xl">
                                                <ul class="nav nav-tabs justify-content-lg-between">
                                                    <li class="nav-item">
                                                        <a class="nav-link active all tab-all" data-toggle="tab"
                                                            href="#all">All</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane table-responsive-lg active" id="all">
                                                        <table
                                                            class="table-tracking table-responsive-lg table-responsive-sm w-100 table datatable-init-export">
                                                            <thead>
                                                                <tr>
                                                                    <th>Pallet</th>
                                                                    <th>Label</th>
                                                                    <th>Netto (Kg)</th>
                                                                    <th>Status Tracking</th>
                                                                    <th>Status Karung</th>
                                                                    <th>Last Updated</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($tracking_status as $key => $ts)
                                                                    <tr>
                                                                        <td><span
                                                                                class="badge badge-dim bg-transparent p-1"><em
                                                                                    class="icon ni ni-layer mr-1"></em>{{ $ts->pallet_code }}</span>
                                                                        </td>
                                                                        <td>{{ isset($ts->label_sample) ? $ts->label_sample : 'Tidak Ada Label' }}
                                                                        </td>
                                                                        <td>{{ $ts->sack_weight }} Kg</td>
                                                                        <td>
                                                                            @if ($ts->track_status == 'Sample QC')
                                                                                <span
                                                                                    class="badge badge-pill badge-warning">{{ $ts->track_status }}</span>
                                                                            @elseif ($ts->track_status == 'Metal Detector')
                                                                                <span
                                                                                    class="badge badge-pill badge-secondary">{{ $ts->track_status }}</span>
                                                                            @elseif ($ts->track_status == 'Rapid Test')
                                                                                <span
                                                                                    class="badge badge-pill badge-danger">{{ $ts->track_status }}</span>
                                                                            @elseif ($ts->track_status == 'Racking')
                                                                                <span
                                                                                    class="badge badge-pill badge-info">{{ $ts->track_status }}</span>
                                                                            @elseif ($ts->track_status == 'OKKPD')
                                                                                <span
                                                                                    class="badge badge-pill badge-success">{{ $ts->track_status }}</span>
                                                                            @elseif ($ts->track_status == 'Shipment')
                                                                                <span
                                                                                    class="badge badge-pill badge-primary">{{ $ts->track_status }}</span>
                                                                            @elseif ($ts->track_status == 'Ready to Shipment')
                                                                                <span
                                                                                    class="badge badge-pill badge-dark">{{ $ts->track_status }}</span>
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @if ($ts->status_sack == 0)
                                                                                <span
                                                                                    class="badge badge-pill badge-danger">Tidak
                                                                                    Lolos</span>
                                                                            @elseif ($ts->status_sack == 1)
                                                                                <span
                                                                                    class="badge badge-pill badge-success">Lolos</span>
                                                                            @elseif ($ts->status_sack == 10)
                                                                                <span
                                                                                    class="badge badge-pill badge-secondary">Belum
                                                                                    Diproses</span>
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                        <td>{{ date('d M Y H:i:s', strtotime($ts->updated_at)) }}
                                                                            WIB</td>
                                                                    </tr>
                                                                @endforeach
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
            </div>
            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="print-tracking">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Tracking Label (Y)</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter" action="{{ route('tracking-pdf') }}" method="POST" id="myForm">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Status Track</label>
                            <select name="track" class="form-control tracking-select" id="">
                                <option value="Rapid Test">Rapid Test</option>
                                <option value="OKKPD">OKKPD</option>
                                <option value="Shipment">Shipment</option>
                            </select>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn-global-print btn btn-lg btn-danger" onclick="submitForm()" type="submit"><em
                                            class="icon ni ni-file-pdf mr-2"></em>PDF</button>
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
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.min.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.min.js?ver=2.9.1') }}"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/datetime/1.3.0/js/dataTables.dateTime.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.table-tracking').DataTable();
            $('.tracking-select').select2({});

            function submitForm() {
                // Get the form element by its ID
                const form = document.getElementById('myForm');

                // Get the selected value from the select element
                const selectedValue = document.querySelector('.tracking-select').value;

                // Create a new URL with the form action and track parameter
                const url = `${form.action}?track=${encodeURIComponent(selectedValue)}`;

                // Open the URL in a new tab
                window.open(url, '_blank');
            }
        });
    </script>
@endsection
