@extends('layouts.app')

@section('title-page')
    Dashboard
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-item')
    active current-page
@endsection
@section('dashboard-menu-content')
    menu-active
@endsection
@section('dashboard-menu')
    active
@endsection
@section('dashboard-primary-menu-item')
    active current-page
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
@endsection
@section('produksi-menu-content')
@endsection
@section('produksi-menu')
@endsection
@section('produksi-transfer-menu-item')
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
                                        <h3 class="nk-block-title page-title">Dashboard</h3>
                                        <div class="nk-block-des text-soft">
                                            <p>Welcome to TruSpices</p>
                                        </div>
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
                                                            {{-- <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li><a href="#"><span>Last 30 Days</span></a></li>
                                                                    <li><a href="#"><span>Last 6 Months</span></a></li>
                                                                    <li><a href="#"><span>Last 1 Years</span></a></li>
                                                                </ul>
                                                            </div> --}}
                                                        </div>
                                                    </li>
                                                    {{-- <li class="nk-block-tools-opt"><a href="#" class="btn btn-primary"><em class="icon ni ni-plus-c"></em><span>Reports</span></a>
                                                    </li> --}}
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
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
                                    <div class="col-xxl-12">
                                        <div class="container">
                                            <div id="owl-demo" class="owl-carousel owl-theme">
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group pb-3 g-2">
                                                                    <div class="card-title card-title-sm">
                                                                        <h6 class="title">Audience Overview</h6>
                                                                        <p>How have your users, sessions, bounce rate
                                                                            metrics trended.</p>
                                                                    </div>
                                                                    <div class="card-tools shrink-0 d-none d-sm-block">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">7
                                                                                    D</a>
                                                                            </li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link active">1
                                                                                    M</a></li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">3
                                                                                    M</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="analytic-ov">
                                                                    <div class="analytic-data-group analytic-ov-group g-3">
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">2.57K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Sessions</div>
                                                                            <div class="amount">3.98K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>47.74%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">28.49%</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">7m 28s</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>0.35%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="analytic-ov-ck">
                                                                        <div class="chartjs-size-monitor">
                                                                            <div class="chartjs-size-monitor-expand">
                                                                                <div class=""></div>
                                                                            </div>
                                                                            <div class="chartjs-size-monitor-shrink">
                                                                                <div class=""></div>
                                                                            </div>
                                                                        </div><canvas
                                                                            class="analytics-line-large chartjs-render-monitor"
                                                                            id="analyticOvData" width="445"
                                                                            height="175"
                                                                            style="display: block; width: 445px; height: 175px;"></canvas>
                                                                    </div>
                                                                    <div class="chart-label-group ms-5">
                                                                        <div class="chart-label">01 Jan, 2020</div>
                                                                        <div class="chart-label d-none d-sm-block">15 Jan,
                                                                            2020</div>
                                                                        <div class="chart-label">30 Jan, 2020</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group pb-3 g-2">
                                                                    <div class="card-title card-title-sm">
                                                                        <h6 class="title">Audience Overview</h6>
                                                                        <p>How have your users, sessions, bounce rate
                                                                            metrics trended.</p>
                                                                    </div>
                                                                    <div class="card-tools shrink-0 d-none d-sm-block">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">7
                                                                                    D</a>
                                                                            </li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link active">1
                                                                                    M</a></li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">3
                                                                                    M</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="analytic-ov">
                                                                    <div class="analytic-data-group analytic-ov-group g-3">
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">2.57K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Sessions</div>
                                                                            <div class="amount">3.98K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>47.74%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">28.49%</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">7m 28s</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>0.35%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="analytic-ov-ck">
                                                                        <div class="chartjs-size-monitor">
                                                                            <div class="chartjs-size-monitor-expand">
                                                                                <div class=""></div>
                                                                            </div>
                                                                            <div class="chartjs-size-monitor-shrink">
                                                                                <div class=""></div>
                                                                            </div>
                                                                        </div><canvas
                                                                            class="analytics-line-large chartjs-render-monitor"
                                                                            id="analyticOvData" width="445"
                                                                            height="175"
                                                                            style="display: block; width: 445px; height: 175px;"></canvas>
                                                                    </div>
                                                                    <div class="chart-label-group ms-5">
                                                                        <div class="chart-label">01 Jan, 2020</div>
                                                                        <div class="chart-label d-none d-sm-block">15 Jan,
                                                                            2020</div>
                                                                        <div class="chart-label">30 Jan, 2020</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group pb-3 g-2">
                                                                    <div class="card-title card-title-sm">
                                                                        <h6 class="title">Audience Overview</h6>
                                                                        <p>How have your users, sessions, bounce rate
                                                                            metrics trended.</p>
                                                                    </div>
                                                                    <div class="card-tools shrink-0 d-none d-sm-block">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">7
                                                                                    D</a>
                                                                            </li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link active">1
                                                                                    M</a></li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">3
                                                                                    M</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="analytic-ov">
                                                                    <div class="analytic-data-group analytic-ov-group g-3">
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">2.57K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Sessions</div>
                                                                            <div class="amount">3.98K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>47.74%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">28.49%</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">7m 28s</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>0.35%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="analytic-ov-ck">
                                                                        <div class="chartjs-size-monitor">
                                                                            <div class="chartjs-size-monitor-expand">
                                                                                <div class=""></div>
                                                                            </div>
                                                                            <div class="chartjs-size-monitor-shrink">
                                                                                <div class=""></div>
                                                                            </div>
                                                                        </div><canvas
                                                                            class="analytics-line-large chartjs-render-monitor"
                                                                            id="analyticOvData" width="445"
                                                                            height="175"
                                                                            style="display: block; width: 445px; height: 175px;"></canvas>
                                                                    </div>
                                                                    <div class="chart-label-group ms-5">
                                                                        <div class="chart-label">01 Jan, 2020</div>
                                                                        <div class="chart-label d-none d-sm-block">15 Jan,
                                                                            2020</div>
                                                                        <div class="chart-label">30 Jan, 2020</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group pb-3 g-2">
                                                                    <div class="card-title card-title-sm">
                                                                        <h6 class="title">Audience Overview</h6>
                                                                        <p>How have your users, sessions, bounce rate
                                                                            metrics trended.</p>
                                                                    </div>
                                                                    <div class="card-tools shrink-0 d-none d-sm-block">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">7
                                                                                    D</a>
                                                                            </li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link active">1
                                                                                    M</a></li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">3
                                                                                    M</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="analytic-ov">
                                                                    <div class="analytic-data-group analytic-ov-group g-3">
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">2.57K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Sessions</div>
                                                                            <div class="amount">3.98K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>47.74%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">28.49%</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">7m 28s</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>0.35%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="analytic-ov-ck">
                                                                        <div class="chartjs-size-monitor">
                                                                            <div class="chartjs-size-monitor-expand">
                                                                                <div class=""></div>
                                                                            </div>
                                                                            <div class="chartjs-size-monitor-shrink">
                                                                                <div class=""></div>
                                                                            </div>
                                                                        </div><canvas
                                                                            class="analytics-line-large chartjs-render-monitor"
                                                                            id="analyticOvData" width="445"
                                                                            height="175"
                                                                            style="display: block; width: 445px; height: 175px;"></canvas>
                                                                    </div>
                                                                    <div class="chart-label-group ms-5">
                                                                        <div class="chart-label">01 Jan, 2020</div>
                                                                        <div class="chart-label d-none d-sm-block">15 Jan,
                                                                            2020</div>
                                                                        <div class="chart-label">30 Jan, 2020</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group pb-3 g-2">
                                                                    <div class="card-title card-title-sm">
                                                                        <h6 class="title">Audience Overview</h6>
                                                                        <p>How have your users, sessions, bounce rate
                                                                            metrics trended.</p>
                                                                    </div>
                                                                    <div class="card-tools shrink-0 d-none d-sm-block">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">7
                                                                                    D</a>
                                                                            </li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link active">1
                                                                                    M</a></li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">3
                                                                                    M</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="analytic-ov">
                                                                    <div class="analytic-data-group analytic-ov-group g-3">
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">2.57K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Sessions</div>
                                                                            <div class="amount">3.98K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>47.74%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">28.49%</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">7m 28s</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>0.35%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="analytic-ov-ck">
                                                                        <div class="chartjs-size-monitor">
                                                                            <div class="chartjs-size-monitor-expand">
                                                                                <div class=""></div>
                                                                            </div>
                                                                            <div class="chartjs-size-monitor-shrink">
                                                                                <div class=""></div>
                                                                            </div>
                                                                        </div><canvas
                                                                            class="analytics-line-large chartjs-render-monitor"
                                                                            id="analyticOvData" width="445"
                                                                            height="175"
                                                                            style="display: block; width: 445px; height: 175px;"></canvas>
                                                                    </div>
                                                                    <div class="chart-label-group ms-5">
                                                                        <div class="chart-label">01 Jan, 2020</div>
                                                                        <div class="chart-label d-none d-sm-block">15 Jan,
                                                                            2020</div>
                                                                        <div class="chart-label">30 Jan, 2020</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group pb-3 g-2">
                                                                    <div class="card-title card-title-sm">
                                                                        <h6 class="title">Audience Overview</h6>
                                                                        <p>How have your users, sessions, bounce rate
                                                                            metrics trended.</p>
                                                                    </div>
                                                                    <div class="card-tools shrink-0 d-none d-sm-block">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">7
                                                                                    D</a>
                                                                            </li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link active">1
                                                                                    M</a></li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">3
                                                                                    M</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="analytic-ov">
                                                                    <div class="analytic-data-group analytic-ov-group g-3">
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">2.57K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Sessions</div>
                                                                            <div class="amount">3.98K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>47.74%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">28.49%</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">7m 28s</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>0.35%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="analytic-ov-ck">
                                                                        <div class="chartjs-size-monitor">
                                                                            <div class="chartjs-size-monitor-expand">
                                                                                <div class=""></div>
                                                                            </div>
                                                                            <div class="chartjs-size-monitor-shrink">
                                                                                <div class=""></div>
                                                                            </div>
                                                                        </div><canvas
                                                                            class="analytics-line-large chartjs-render-monitor"
                                                                            id="analyticOvData" width="445"
                                                                            height="175"
                                                                            style="display: block; width: 445px; height: 175px;"></canvas>
                                                                    </div>
                                                                    <div class="chart-label-group ms-5">
                                                                        <div class="chart-label">01 Jan, 2020</div>
                                                                        <div class="chart-label d-none d-sm-block">15 Jan,
                                                                            2020</div>
                                                                        <div class="chart-label">30 Jan, 2020</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group pb-3 g-2">
                                                                    <div class="card-title card-title-sm">
                                                                        <h6 class="title">Audience Overview</h6>
                                                                        <p>How have your users, sessions, bounce rate
                                                                            metrics trended.</p>
                                                                    </div>
                                                                    <div class="card-tools shrink-0 d-none d-sm-block">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">7
                                                                                    D</a>
                                                                            </li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link active">1
                                                                                    M</a></li>
                                                                            <li class="nav-item"><a href="#"
                                                                                    class="nav-link">3
                                                                                    M</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="analytic-ov">
                                                                    <div class="analytic-data-group analytic-ov-group g-3">
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">2.57K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Sessions</div>
                                                                            <div class="amount">3.98K</div>
                                                                            <div class="change up"><em
                                                                                    class="icon ni ni-arrow-long-up"></em>47.74%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">28.49%</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>12.37%
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title">Users</div>
                                                                            <div class="amount">7m 28s</div>
                                                                            <div class="change down"><em
                                                                                    class="icon ni ni-arrow-long-down"></em>0.35%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="analytic-ov-ck">
                                                                        <div class="chartjs-size-monitor">
                                                                            <div class="chartjs-size-monitor-expand">
                                                                                <div class=""></div>
                                                                            </div>
                                                                            <div class="chartjs-size-monitor-shrink">
                                                                                <div class=""></div>
                                                                            </div>
                                                                        </div><canvas
                                                                            class="analytics-line-large chartjs-render-monitor"
                                                                            id="analyticOvData" width="445"
                                                                            height="175"
                                                                            style="display: block; width: 445px; height: 175px;"></canvas>
                                                                    </div>
                                                                    <div class="chart-label-group ms-5">
                                                                        <div class="chart-label">01 Jan, 2020</div>
                                                                        <div class="chart-label d-none d-sm-block">15 Jan,
                                                                            2020</div>
                                                                        <div class="chart-label">30 Jan, 2020</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="customNavigation prev_next">
                                                <a class="prev">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="feather feather-chevron-left">
                                                        <polyline points="15 18 9 12 15 6"></polyline>
                                                    </svg>
                                                </a>
                                                <a class="next">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="feather feather-chevron-right">
                                                        <polyline points="9 18 15 12 9 6"></polyline>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner table-responsive-xl">
                                                <h5 class="mb-3">Produksi Hari Ini</h5>
                                                <table class="{{-- datatable-init --}} table w-100">
                                                    <thead>
                                                        <tr>
                                                            <th>Label</th>
                                                            <th>Line</th>
                                                            <th>Team Leader</th>
                                                            <th>Shift</th>
                                                            <th>Supervisor</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {{-- <tr>
                                                            <td>X.CL.FRD.0001</td>
                                                            <td>CL - Cloves</td>
                                                            <td>FRD - Ferdy</td>
                                                            <td>A</td>
                                                            <td>Brandon</td>
                                                            <td><span
                                                                    class="badge badge-md bg-info text-white border-white round-lg">Shift
                                                                    1</span></td>
                                                            <td>Karjo</td>
                                                            <td>
                                                                Elfath <br>
                                                                <em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                            </td>
                                                            <td><a href="{{ route('detail-produksi') }}"
                                                                    class="btn btn-primary">Detail</a></td>
                                                        </tr> --}}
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
@endsection

@section('script')
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.min.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.min.js?ver=2.9.1') }}"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-production-home') }}',
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    // {data: 'bahan_baku', name: 'raw_materials.kode_bahan_baku', orderable:true, searchable:true},
                    // {data: 'supplier', name: 'suppliers.kode_supplier', orderable:true, searchable:true},
                    {
                        data: 'line',
                        name: 'share_lines.line',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'leader',
                        name: 'user_leader',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'share_lines.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'supervisor',
                        name: 'user_supervisor',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'created_by',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });

        var Lowl = $("#owl-demo");
        Lowl.owlCarousel({
            items: 1, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: true,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            pagination: true,
        })

        $(".next").click(function() {
            Lowl.trigger('owl.next');
        });

        $(".prev").click(function() {
            Lowl.trigger('owl.prev');
        });

        Lowl.trigger('owl.play', false);
    </script>
@endsection
