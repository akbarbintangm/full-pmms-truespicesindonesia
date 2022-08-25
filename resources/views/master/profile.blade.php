@extends('layouts.app')

@section('title-page')
    Profile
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
                            <div class="nk-block">
                                <div class="card card-bordered">
                                    <div class="card-aside-wrap">
                                        <div class="card-inner card-inner-lg">
                                            <div class="nk-block-head nk-block-head-lg">
                                                <div class="nk-block-between">
                                                    <div class="nk-block-head-content">
                                                        <h4 class="nk-block-title">Personal Information</h4>
                                                        <div class="nk-block-des">
                                                            <p>Basic info, like your name and address, that you use on
                                                                Truespices Indonesia.</p>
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
                                                <div class="nk-data data-list">
                                                    <div class="data-head">
                                                        <h6 class="overline-title">Basics</h6>
                                                    </div>
                                                    <div class="data-item" data-toggle="modal"
                                                        data-target="#modal-update-profile">
                                                        <div class="data-col">
                                                            <span class="data-label">Full Name</span>
                                                            <span class="data-value">{{ Auth::user()->name; }}</span>
                                                        </div>
                                                        <div class="data-col data-col-end"><span class="data-more"><em
                                                                    class="icon ni ni-forward-ios"></em></span></div>
                                                    </div><!-- data-item -->
                                                    <div class="data-item">
                                                        <div class="data-col">
                                                            <span class="data-label">Email</span>
                                                            <span class="data-value">{{ Auth::user()->email; }}</span>
                                                        </div>
                                                        <div class="data-col data-col-end"><span
                                                                class="data-more disable"><em
                                                                    class="icon ni ni-lock-alt"></em></span></div>
                                                    </div><!-- data-item -->
                                                    <div class="data-item" data-toggle="modal"
                                                        data-target="#modal-update-profile">
                                                        <div class="data-col">
                                                            <span class="data-label">Phone Number</span>
                                                            <span class="data-value  {{ Auth::user()->phone == null ? 'text-danger' : 'text-soft'  }}">{{ Auth::user()->phone == null ? 'Phone number not added!' : Auth::user()->phone  }}</span>
                                                        </div>
                                                        <div class="data-col data-col-end"><span class="data-more"><em
                                                                    class="icon ni ni-forward-ios"></em></span></div>
                                                    </div><!-- data-item -->
                                                </div><!-- data-list -->
                                                <div class="nk-data data-list">
                                                    <div class="data-head">
                                                        <h6 class="overline-title">Security</h6>
                                                    </div>
                                                    <div class="data-item">
                                                        <div class="data-col">
                                                            <span class="data-label">Password</span>
                                                            <span class="data-value">**************</span>
                                                        </div>
                                                        <div class="data-col data-col-end"><a href="#"
                                                                data-toggle="modal" data-target="#modal-update-password"
                                                                class="link link-primary">Change</a></div>
                                                    </div><!-- data-item -->
                                                </div><!-- data-list -->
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
                                                        <li><a class="active" href="{{ route('view-profile') }}"><em
                                                                    class="icon ni ni-user-fill-c"></em><span>Personal
                                                                    Infomation</span></a></li>
                                                        <li><a href="{{ route('account-activity') }}"><em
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
                    <form action="{{ route('update-profile') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="default-06">Full Name</label>
                            <div class="form-control-wrap ">
                                <input name="name" id="name_user" type="text" class="form-control" required
                                    placeholder="Cth: Kadek" value="{{ Auth::user()->name; }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">Email</label>
                                <div class="form-control-wrap ">
                                    <input name="email" id="email_user" type="email" class="form-control" required
                                        placeholder="Cth: enricoreky@gmail.com" value="{{ Auth::user()->email; }}" disabled="disabled">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">No. Telpon</label>
                                <div class="form-control-wrap ">
                                    <input name="phone" id="phone_user" type="text" class="form-control" required
                                        placeholder="Cth: 08974879215" value="{{ Auth::user()->phone; }}">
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
                    {{-- <form class="form-validate is-alter">
                        @csrf --}}
                        <div class="form-group">
                            <label class="form-label" for="default-06">Password Lama</label>
                            <div class="form-control-wrap">
                                <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch lg"
                                    data-target="password_old">
                                    <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                    <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                </a>
                                <input name="password_old" id="password_old" autocomplete="new-password" type="password"
                                    class="form-control form-control-lg input-check-password" required
                                    placeholder="Enter your old password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Password Baru</label>
                            <div class="form-control-wrap">
                                <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch lg"
                                    data-target="password_new">
                                    <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                    <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                </a>
                                <input name="password_new" id="password_new" autocomplete="new-password" type="password"
                                    class="form-control form-control-lg input-check-password" required
                                    placeholder="Enter your new password">
                            </div>
                        </div>
                        <div class="form-group text-left mt-3 password-checker"></div>
                        <div class="form-group text-right mt-3">
                            <button class="check-password btn btn-lg btn-primary">Simpan</button>
                        </div>
                    {{-- </form> --}}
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
    $(document).ready(function () {
        $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        $('.check-password').attr('disabled','disabled');
        $('#password_new').attr('disabled','disabled');
        $('.check-password').attr('disabled','disabled');
        $('#password_old').on('keyup', function() {
            if($('#password_old').val() == '') {
                $('#password_new').attr('disabled','disabled');
                $('.check-password').attr('disabled','disabled');
            } else {
                $('#password_new').removeAttr('disabled','disabled');
                $('.check-password').attr('disabled','disabled');
            }
        });
        $('#password_new').on('keyup', function() {
            if($('#password_new').val() == '') {
                $('.check-password').attr('disabled','disabled');
            } else {
                $('.check-password').removeAttr('disabled','disabled');
            }
        });
        $('.check-password').on('click', function(e) {
            e.preventDefault();
            var url_update = '{{ route('update-password-profile') }}';
            var url_logout = '{{ route('reset-auth-logout') }}';
            var password_old = $('#password_old').val();
            var password_new = $('#password_new').val();
            $.ajax({
                url: url_update,
                type: 'GET',
                enctype: 'multipart/form-data',
                data: {
                    password_old : password_old,
                    password_new : password_new
                },
                dataType: 'json',
                async: false,
                beforeSend: function() {},
                success: function(data) {
                    if((!data) || ($.trim(data)=='') || ($.trim(data)==null) || (data==null)) {
                        $('.password-checker').html('');
                        //error.play();
                        //clearconsole();
                    }
                    else {
                        if((!data.return_data) || ($.trim(data.return_data)=='') || ($.trim(data.return_data)==null) || (data.return_data==null)) {
                            $('.password-checker').html(data.alert_data);
                        }
                        else {
                            $('.password-checker').html(data.alert_data);
                            /* window.setTimeout(function() { */
                                window.location.href = url_logout;
                            /* }, 5000); */
                        }
                        //success.play();
                        //clearconsole();
                    }
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    $('.password-checker').html(data.alert_data);
                    //error.play();
                    //clearconsole();
                }
            });
        });
    });
    </script>
@endsection
