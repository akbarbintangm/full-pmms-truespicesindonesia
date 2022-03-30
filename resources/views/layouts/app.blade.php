<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="js">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="shortcut icon" href="./images/favicon.png">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    <link rel="stylesheet" href="{{ asset('lib/css/dashlite/dashlite.css') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}">
</head>

<body class="nk-body @yield('body')">
    <div class="nk-app-root">
        {{-- main @s --}}
        <div class="nk-main">
            @yield('content')
        </div>
        {{-- main @e --}}
    </div>
    {{-- app-root @e --}}
    {{-- JavaScript --}}
    <script src="{{ asset('lib/js/dashlite/bundle.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite/scripts.js') }}"></script>
    @yield('script')
    <script src="{{ asset('lib/js/main.js') }}"></script>
</body>

</html>
