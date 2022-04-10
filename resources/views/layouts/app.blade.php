<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ config('app.name', 'TruSpices Indonesia') }}</title> --}}
    <title>@yield('title-page') - TruSpices Indonesia</title>
    <link rel="shortcut icon" href="{{ asset('lib/images/favicon.png') }}">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.css?ver=2.9.1') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}">
    <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
    @yield('meta-link')
    {{-- <script type="text/javascript">
        var scanner = new Instascan.Scanner({
            video: document.getElementById('preview'),
            scanPeriod: 5,
            mirror: false
        });
        scanner.addListener('scan', function(content) {
            alert(content);
            //window.location.href=content;
        });
        Instascan.Camera.getCameras().then(function(cameras) {
            if (cameras.length > 0) {
                scanner.start(cameras[0]);
                $('[name="options"]').on('change', function() {
                    if ($(this).val() == 1) {
                        if (cameras[0] != "") {
                            scanner.start(cameras[0]);
                        } else {
                            alert('No Front camera found!');
                        }
                    } else if ($(this).val() == 2) {
                        if (cameras[1] != "") {
                            scanner.start(cameras[1]);
                        } else {
                            alert('No Back camera found!');
                        }
                    }
                });
            } else {
                console.error('No cameras found.');
                alert('No cameras found.');
            }
        }).catch(function(e) {
            console.error(e);
            alert(e);
        });
    </script> --}}
</head>

<body class="nk-body @yield('body')">
    <div class="nk-app-root">
        @yield('content')
    </div>
    @include('layouts.modal')
    {{-- app-root @e --}}
    {{-- JavaScript --}}
    <script src="{{ asset('lib/js/dashlite-dashboard/bundle.js?ver=2.9.1') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/scripts.js?ver=2.9.1') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
    @yield('script')
    <script src="{{ asset('lib/js/main.js') }}"></script>
</body>

</html>
