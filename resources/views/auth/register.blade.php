@extends('layouts.app')

@section('title-page')
Register
@endsection

@section('body')
ui-rounder npc-default pg-auth
@endsection

@section('content')
{{-- main @s --}}
<div class="nk-main ">
    {{-- wrap @s --}}
    <div class="nk-wrap nk-wrap-nosidebar">
        {{-- content @s --}}
        <div class="nk-content ">
            <div class="nk-split nk-split-page nk-split-md">
                <div class="nk-split-content nk-block-area nk-block-area-column nk-auth-container bg-white w-lg-45">
                    <div class="absolute-top-right d-lg-none p-3 p-sm-5">
                        <a href="#" class="toggle btn btn-white btn-icon btn-light" data-target="athPromo"><em
                            class="icon ni ni-info"></em></a>
                        </div>
                        <div class="nk-block nk-block-middle nk-auth-body">
                            <div class="brand-logo pb-5">
                                <a href="html/index.html" class="logo-link">
                                    <img class="logo-light logo-img logo-img-lg" src="{{ asset('lib/images/logo.png') }}"
                                    srcset="{{ asset('lib/images/logo2x.png') }} 2x" alt="logo">
                                    <img class="logo-dark logo-img logo-img-lg"
                                    src="{{ asset('lib/images/logo-dark.png') }}"
                                    srcset="{{ asset('lib/images/logo-dark2x.png') }} 2x" alt="logo-dark">
                                </a>
                            </div>
                            <div class="nk-block-head">
                                <div class="nk-block-head-content">
                                    <h5 class="nk-block-title">Register</h5>
                                    <div class="nk-block-des pb-2">
                                        <p>Create New Account</p>
                                    </div>
                                    @error('email')
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                    @enderror
                                    @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                    @endif
                                    @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                    @endif
                                    @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                    @endif
                                    @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                    @endif
                                </div>
                            </div>{{-- .nk-block-head --}}
                            <form action="{{ route('register') }}" class="form-validate is-alter" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label class="form-label" for="name">Name</label>
                                    <div class="form-control-wrap">
                                        <input name="name" type="text" class="form-control form-control-lg" id="name"
                                        placeholder="Enter your name" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="email">Email or Username</label>
                                    <div class="form-control-wrap">
                                        <input name="email" type="email" class="form-control form-control-lg" id="email"
                                        placeholder="Enter your email address or username" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="password">Password</label>
                                    <div class="form-control-wrap">
                                        <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch lg"
                                        data-target="password">
                                        <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                        <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                    </a>
                                    <input name="password" type="password" class="form-control form-control-lg" id="password"
                                    placeholder="Enter your password" required>
                                </div>
                            </div>
                            {{-- <div class="form-group">
                                <div class="custom-control custom-control-xs custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkbox">
                                    <label class="custom-control-label" for="checkbox">I agree to Dashlite <a
                                        tabindex="-1" href="#">Privacy Policy</a> &amp; <a tabindex="-1" href="#">
                                            Terms.</a></label>
                                        </div>
                                    </div> --}}
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-lg btn-primary btn-block">Register</button>
                                    </div>
                                </form>{{-- form --}}
                                <div class="form-note-s2 pt-4"> Already have an account ? <a class="text-primary" href="{{ route('auth-login') }}"><strong>Sign in
                                    instead</strong></a>
                                </div>

                            </div>{{-- .nk-block --}}
                            <div class="nk-block nk-auth-footer">
                                <div class="nk-block-between">
                                    <ul class="nav nav-sm">
                                        <li class="nav-item">
                                            <a class="nav-link" target="_blank"
                                            href="https://truspices.com/terms-and-conditions">Terms & Conditions</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" target="_blank"
                                            href="https://truspices.com/contact">Contact</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" target="_blank" href="https://truspices.com/help">Help</a>
                                        </li>

                                    </ul>{{-- nav --}}
                                </div>
                                <div class="mt-3">
                                    <p>&copy; 2020 PT. TruSpices Indonesia. All Rights Reserved.</p>
                                </div>
                            </div>{{-- nk-block --}}
                        </div>{{-- nk-split-content --}}
                        <div class="nk-split-content nk-split-stretch bg-lighter d-flex toggle-break-lg toggle-slide toggle-slide-right"
                        data-content="athPromo" data-toggle-screen="lg" data-toggle-overlay="true">
                        <div class="slider-wrap w-100 w-max-550px p-3 p-sm-5 m-auto">
                            <div class="slider-init" data-slick='{"dots":true, "arrows":false}'>
                                <div class="slider-item">
                                    <div class="nk-feature nk-feature-center">
                                        <div class="nk-feature-img">
                                            <img class="round" src="{{ asset('lib/images/slides/Saly-2.png') }}"
                                            srcset="{{ asset('lib/images/slides/Saly-2.png') }} 2x" alt="">
                                        </div>
                                        <div class="nk-feature-content py-4 p-sm-5">
                                            <h4>Trusted</h4>
                                            <p>Honest, sincere and direct. A Company that customers can trust. Trust is
                                                built through actions that reflect unquestionable integrity and business
                                                ethics.</p>
                                            </div>
                                        </div>
                                    </div>{{-- .slider-item --}}
                                    <div class="slider-item">
                                        <div class="nk-feature nk-feature-center">
                                            <div class="nk-feature-img">
                                                <img class="round" src="{{ asset('lib/images/slides/Saly-3.png') }}"
                                                srcset="{{ asset('lib/images/slides/Saly-3.png') }} 2x" alt="">
                                            </div>
                                            <div class="nk-feature-content py-4 p-sm-5">
                                                <h4>Realible</h4>
                                                <p>No compromises are made in ensuring that our customers only receive the best.
                                                    We take pride in answering our customers’ needs through our quality spices.
                                                </p>
                                            </div>
                                        </div>
                                    </div>{{-- .slider-item --}}
                                    <div class="slider-item">
                                        <div class="nk-feature nk-feature-center">
                                            <div class="nk-feature-img">
                                                <img class="round" src="{{ asset('lib/images/slides/Saly-31.png') }}"
                                                srcset="{{ asset('lib/images/slides/Saly-31.png') }} 2x" alt="">
                                            </div>
                                            <div class="nk-feature-content py-4 p-sm-5">
                                                <h4>Ultimate Partner in Spices</h4>
                                                <p>Working as a solid & fun team, based on deep understanding toward others and
                                                    oneself, to achieve organization purposes and sustainable improvement.</p>
                                                </div>
                                            </div>
                                        </div>{{-- .slider-item --}}
                                    </div>{{-- .slider-init --}}
                                    <div class="slider-dots"></div>
                                    <div class="slider-arrows"></div>
                                </div>{{-- .slider-wrap --}}
                            </div>{{-- nk-split-content --}}
                        </div>{{-- nk-split --}}
                    </div>
                    {{-- wrap @e --}}
                </div>
                {{-- content @e --}}
            </div>
            {{-- main @e --}}
            @endsection
