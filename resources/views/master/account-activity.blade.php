@extends('layouts.app')

@section('title-page')
    Account Activity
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
    active current-page
@endsection
@section('user-menu-content')
    menu-active
@endsection
@section('user-menu')
    active
@endsection
@section('user-karyawan-menu-item')
    active current-page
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
                            <div class="nk-block">
                                <div class="card card-bordered">
                                    <div class="card-aside-wrap">
                                        <div class="card-inner card-inner-lg">
                                            <div class="nk-block-head nk-block-head-lg">
                                                <div class="nk-block-between">
                                                    <div class="nk-block-head-content">
                                                        <h4 class="nk-block-title">Account Activity</h4>
                                                        <div class="nk-block-des">
                                                            <p>Monitoring every activity on this website</p>
                                                        </div>
                                                    </div>
                                                    <div class="nk-block-head-content align-self-start d-lg-none">
                                                        <a href="#" class="toggle btn btn-icon btn-trigger mt-n1"
                                                            data-target="userAside"><em
                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                    </div>
                                                </div>
                                            </div><!-- .nk-block-head -->
                                            <div class="nk-block">
                                                <div class="card card-preview">
                                                    <div class="card-inner">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active" data-toggle="tab"
                                                                    href="#tabItem1">All</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" data-toggle="tab"
                                                                    href="#tabItem2">Today</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" data-toggle="tab"
                                                                    href="#tabItem3">Weekly</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" data-toggle="tab"
                                                                    href="#tabItem4">Monthly</a>
                                                            </li>
                                                        </ul>
                                                        <div class="tab-content">
                                                            <div class="tab-pane active" id="tabItem1">

                                                                <table class="datatable-init table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td><em
                                                                                    class="icon ni ni-calendar-alt-fill mr-1"></em><span>{{ date('l, d F Y - H:i:s') }}
                                                                                    WIB</span> </td>
                                                                            <td>
                                                                                <div
                                                                                    class="nk-notification-item dropdown-inner p-1">
                                                                                    <div class="nk-notification-icon">
                                                                                        <em
                                                                                            class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                                                    </div>
                                                                                    <div class="nk-notification-content">
                                                                                        <div class="nk-notification-text">
                                                                                            You have requested to
                                                                                            <span>Widthdrawl</span>
                                                                                        </div>
                                                                                        <div class="nk-notification-time">2
                                                                                            hrs ago</div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="tab-pane" id="tabItem2">
                                                                <table class="datatable-init table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td><em
                                                                                    class="icon ni ni-calendar-alt-fill mr-1"></em><span>{{ date('l, d F Y - H:i:s') }}
                                                                                    WIB</span> </td>
                                                                            <td>
                                                                                <div
                                                                                    class="nk-notification-item dropdown-inner p-1">
                                                                                    <div class="nk-notification-icon">
                                                                                        <em
                                                                                            class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                                                    </div>
                                                                                    <div class="nk-notification-content">
                                                                                        <div class="nk-notification-text">
                                                                                            You have requested to
                                                                                            <span>Widthdrawl</span>
                                                                                        </div>
                                                                                        <div class="nk-notification-time">2
                                                                                            hrs ago</div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="tab-pane" id="tabItem3">
                                                                <table class="datatable-init table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td><em
                                                                                    class="icon ni ni-calendar-alt-fill mr-1"></em><span>{{ date('l, d F Y - H:i:s') }}
                                                                                    WIB</span> </td>
                                                                            <td>
                                                                                <div
                                                                                    class="nk-notification-item dropdown-inner p-1">
                                                                                    <div class="nk-notification-icon">
                                                                                        <em
                                                                                            class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                                                    </div>
                                                                                    <div class="nk-notification-content">
                                                                                        <div class="nk-notification-text">
                                                                                            You have requested to
                                                                                            <span>Widthdrawl</span>
                                                                                        </div>
                                                                                        <div class="nk-notification-time">2
                                                                                            hrs ago</div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="tab-pane" id="tabItem4">
                                                                <table class="datatable-init table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td><em
                                                                                    class="icon ni ni-calendar-alt-fill mr-1"></em><span>{{ date('l, d F Y - H:i:s') }}
                                                                                    WIB</span> </td>
                                                                            <td>
                                                                                <div
                                                                                    class="nk-notification-item dropdown-inner p-1">
                                                                                    <div class="nk-notification-icon">
                                                                                        <em
                                                                                            class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                                                    </div>
                                                                                    <div class="nk-notification-content">
                                                                                        <div class="nk-notification-text">
                                                                                            You have requested to
                                                                                            <span>Widthdrawl</span>
                                                                                        </div>
                                                                                        <div class="nk-notification-time">2
                                                                                            hrs ago</div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div><!-- .card-preview -->
                                            </div><!-- .nk-block -->
                                        </div>
                                        <div class="card-aside card-aside-left user-aside toggle-slide toggle-slide-left toggle-break-lg"
                                            data-content="userAside" data-toggle-screen="lg" data-toggle-overlay="true">
                                            <div class="card-inner-group" data-simplebar>
                                                <div class="card-inner">
                                                    <div class="user-card">
                                                        <div class="user-avatar bg-primary">
                                                            <span>
                                                                {{ $firstName[0]."".$lastName[0] }}
                                                            </span>
                                                        </div>
                                                        <div class="user-info">
                                                            <span class="lead-text">{{ Auth::user()->name; }}</span>
                                                            <span class="sub-text">{{ Auth::user()->role; }}</span>
                                                        </div>
                                                    </div><!-- .user-card -->
                                                </div><!-- .card-inner -->

                                                <div class="card-inner p-0">
                                                    <ul class="link-list-menu">
                                                        <li><a href="{{ route('view-profile') }}"><em
                                                                    class="icon ni ni-user-fill-c"></em><span>Personal
                                                                    Infomation</span></a></li>
                                                        <li><a class="active" href="{{ route('account-activity') }}"><em
                                                                    class="icon ni ni-activity-round-fill"></em><span>Account
                                                                    Activity</span></a></li>
                                                    </ul>
                                                </div><!-- .card-inner -->
                                            </div><!-- .card-inner-group -->
                                        </div><!-- card-aside -->
                                    </div><!-- .card-aside-wrap -->
                                </div><!-- .card -->
                            </div><!-- .nk-block -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- content @e -->
            {{-- content @e --}}
            {{-- footer @s --}}
            @include('layouts.footer')

            {{-- footer @e --}}
        </div>
        {{-- wrap @s --}}
    </div>
    {{-- main @e --}}

    <div class="modal fade" tabindex="-1" id="modal-update-profile">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Profil</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="{{ route('tambah-user') }}" method="POST" class="form-validate is-alter"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label class="form-label" for="default-06">Full Name</label>
                            <div class="form-control-wrap ">
                                <input name="name" id="name_user" type="text" class="form-control" required
                                    placeholder="Cth: Kadek">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">Email</label>
                                <div class="form-control-wrap ">
                                    <input name="email" id="email_user" type="email" class="form-control" required
                                        placeholder="Cth: enricoreky@gmail.com">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">No. Telpon</label>
                                <div class="form-control-wrap ">
                                    <input name="phone" id="phone_user" type="text" class="form-control" required
                                        placeholder="Cth: 08974879215">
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

    <div class="modal fade" tabindex="-1" id="modal-update-password">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Password</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="{{ route('tambah-user') }}" method="POST" class="form-validate is-alter"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label class="form-label" for="default-06">Password Lama</label>
                            <div class="form-control-wrap">
                                <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch lg"
                                    data-target="password">
                                    <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                    <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                </a>
                                <input name="password-old" autocomplete="new-password" type="password"
                                    class="form-control form-control-lg" required id="password"
                                    placeholder="Enter your old password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Password Baru</label>
                            <div class="form-control-wrap">
                                <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch lg"
                                    data-target="password">
                                    <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                    <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                </a>
                                <input name="password-new" autocomplete="new-password" type="password"
                                    class="form-control form-control-lg" required id="password"
                                    placeholder="Enter your new password">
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
@endsection
