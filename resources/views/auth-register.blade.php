@extends('layouts.app')

@section('body')
    ui-rounder npc-default pg-auth
@endsection

@section('content')
    <div class="nk-main ">
       
        <div class="nk-wrap nk-wrap-nosidebar">
            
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
                                    <img class="logo-light logo-img logo-img-lg" src="{{ asset('lib/images/logo-full.png') }}"
                                        srcset="{{ asset('lib/images/logo-full.png') }} 2x" alt="logo">
                                    <img class="logo-dark logo-img logo-img-lg" src="{{ asset('lib/images/logo-full.png') }}"
                                        srcset="{{ asset('lib/images/logo-full.png') }} 2x" alt="logo-dark">
                                </a>
                            </div>
                            <div class="nk-block-head">
                                <div class="nk-block-head-content">
                                    <h5 class="nk-block-title">Register</h5>
                                    <div class="nk-block-des">
                                        <p>Create New Dashlite Account</p>
                                    </div>
                                </div>
                            </div><!-- .nk-block-head -->
                            <form action="html/pages/auths/auth-success.html">
                                <div class="form-group">
                                    <label class="form-label" for="name">Name</label>
                                    <input type="text" class="form-control form-control-lg" id="name"
                                        placeholder="Enter your name">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="text" class="form-control form-control-lg" id="email"
                                        placeholder="Enter your email address">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="password">Passcode</label>
                                    <div class="form-control-wrap">
                                        <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch"
                                            data-target="password">
                                            <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                            <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                        </a>
                                        <input type="password" class="form-control form-control-lg" id="password"
                                            placeholder="Enter your passcode">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-control-xs custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="checkbox">
                                        <label class="custom-control-label" for="checkbox">I agree to Dashlite <a
                                                tabindex="-1" href="#">Privacy Policy</a> &amp; <a tabindex="-1" href="#">
                                                Terms.</a></label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-lg btn-primary btn-block">Register</button>
                                </div>
                            </form><!-- form -->
                            <div class="form-note-s2 pt-4"> Already have an account ? <a
                                    href="/auth-login"><strong>Sign in instead</strong></a>
                            </div>
                            
                        </div><!-- .nk-block -->
                        <div class="nk-block nk-auth-footer">
                            <div class="nk-block-between">
                                <ul class="nav nav-sm">
                                    <li class="nav-item">
                                        <a class="nav-link" href="http://truspices.com/terms-and-conditions"
                                            target="_blank">Terms & Condition</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#">Privacy Policy</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#">Help</a>
                                    </li>
                                    
                                </ul><!-- nav -->
                            </div>
                            <div class="mt-3">
                                <p>&copy; 2019 DashLite. All Rights Reserved.</p>
                            </div>
                        </div><!-- nk-block -->
                    </div><!-- nk-split-content -->
                    <div class="nk-split-content nk-split-stretch bg-lighter d-flex toggle-break-lg toggle-slide toggle-slide-right"
                        data-content="athPromo" data-toggle-screen="lg" data-toggle-overlay="true">
                        <div class="slider-wrap w-100 w-max-550px p-3 p-sm-5 m-auto">
                            <div class="slider-init" data-slick='{"dots":true, "arrows":false}'>
                                <div class="slider-item">
                                    <div class="nk-feature nk-feature-center">
                                        <div class="nk-feature-img">
                                            <img class="round" src="./images/slides/promo-a.png"
                                                srcset="./images/slides/promo-a2x.png 2x" alt="">
                                        </div>
                                        <div class="nk-feature-content py-4 p-sm-5">
                                            <h4>Dashlite</h4>
                                            <p>You can start to create your products easily with its user-friendly design &
                                                most completed responsive layout.</p>
                                        </div>
                                    </div>
                                </div><!-- .slider-item -->
                                <div class="slider-item">
                                    <div class="nk-feature nk-feature-center">
                                        <div class="nk-feature-img">
                                            <img class="round" src="./images/slides/promo-b.png"
                                                srcset="./images/slides/promo-b2x.png 2x" alt="">
                                        </div>
                                        <div class="nk-feature-content py-4 p-sm-5">
                                            <h4>Dashlite</h4>
                                            <p>You can start to create your products easily with its user-friendly design &
                                                most completed responsive layout.</p>
                                        </div>
                                    </div>
                                </div><!-- .slider-item -->
                                <div class="slider-item">
                                    <div class="nk-feature nk-feature-center">
                                        <div class="nk-feature-img">
                                            <img class="round" src="./images/slides/promo-c.png"
                                                srcset="./images/slides/promo-c2x.png 2x" alt="">
                                        </div>
                                        <div class="nk-feature-content py-4 p-sm-5">
                                            <h4>Dashlite</h4>
                                            <p>You can start to create your products easily with its user-friendly design &
                                                most completed responsive layout.</p>
                                        </div>
                                    </div>
                                </div><!-- .slider-item -->
                            </div><!-- .slider-init -->
                            <div class="slider-dots"></div>
                            <div class="slider-arrows"></div>
                        </div><!-- .slider-wrap -->
                    </div><!-- nk-split-content -->
                </div><!-- nk-split -->
            </div>
            
        </div>
        
    </div>
    {{-- main @e --}}
@endsection

@section('script')
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script>
    <script>

    </script>
@endsection
