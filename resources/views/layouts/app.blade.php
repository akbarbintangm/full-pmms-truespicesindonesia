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
    <link rel="icon" href="{{ asset('lib/images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('lib/images/favicon.png') }}">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.min.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.min.css?ver=2.9.1') }}">
    {{-- <link rel="stylesheet" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script> --}}
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap4-tagsinput@4.1.3/tagsinput.css">
    <link href="https://cdn.jsdelivr.net/npm/dual-listbox/dist/dual-listbox.css" rel="stylesheet" />

    @yield('meta-link')
</head>

<body class="nk-body @yield('body')">
    <div class="nk-app-root">
        @yield('content')
    </div>
    {{-- JavaScript --}}
    <script src="{{ asset('lib/js/dashlite-dashboard/bundle.min.js?ver=2.9.1') }}" type="text/javascript"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/scripts.min.js?ver=2.9.1') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script> --}}
    {{-- <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script> --}}
    {{-- <script src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js" type="text/javascript"></script> --}}
    <script src="{{ asset('lib/js/main.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap4-tagsinput@4.1.3/tagsinput.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dual-listbox/dist/dual-listbox.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    @yield('script')
    <script type="text/javascript">
        var success = new Audio('{{ asset('lib/sound/success.mp3') }}');
        var error = new Audio('{{ asset('lib/sound/error.mp3') }}');
        /* Notifications */
        function reloadDotsNotifications(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('get-notifications') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('#dot-notifications').removeClass('icon-status-light');
                    $('#dot-notifications').removeClass('icon-status-success');
                },
                success: function(data) {
                    $('#dot-notifications').addClass(data.dots_notifications);
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }
        /* Centered Popup Print Label */
        function centeredPopup(url, winName, w, h, scroll) {
            LeftPosition = (screen.width) ? (screen.width - w) / 2 : 0;
            TopPosition = (screen.height) ? (screen.height - h) / 2 : 0;
            settings = 'height=' + h + ',width=' + w + ',top=' + TopPosition + ',left=' + LeftPosition +
                ',scrollbars=' + scroll + ',resizable'
            popupWindow = window.open(url, winName, settings)
        }
        /* Clear Console */
        function clearconsole() {
            console.log(window.console);
            if (window.console || window.console.firebug) {
                console.clear();
            }
        }
        /* Error Message */
        function errorMessageToast() {
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Error permintaan ke Server, mohon ulangi sekali lagi.',
                showConfirmButton: false,
                timer: 5000,
                toast: true
            });
            //clearconsole();
            //error.play();
        }
        /* Document Ready */
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $('.notifications').on('click', function() {
                $.ajax({
                    url: '{{ route('notifications') }}',
                    method: 'GET',
                    _token: token,
                    data: {},
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        $('.nk-notification').html(data.notifications);
                        $('#dot-notifications').removeClass('icon-status-success').addClass(
                            'icon-status-light');
                        //clearconsole();
                    }
                });
            });
            //clearconsole();
        });
        var Lowl = $("#owl-demo");
        Lowl.owlCarousel({
            items: 4, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: false,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            rtl: true,
            pagination: false,
        })
        $(".next").click(function() {
            Lowl.trigger('owl.next');
        });
        $(".prev").click(function() {
            Lowl.trigger('owl.prev');
        });
        Lowl.trigger('owl.play', false);
    </script>
</body>

</html>
