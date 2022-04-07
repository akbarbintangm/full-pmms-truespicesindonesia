<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ config('app.name', 'TruSpices Indonesia') }}</title> --}}
    <title>TruSpices Indonesia</title>
    <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.css?ver=2.9.1') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}">
</head>

<body class="bg-white" onload="printPromot()">
    <div class="card card-preview rounded-lg">
        <div class="card-inner">
                    <div class="invoice-wrap">
                        <div class="invoice-brand text-center">
                            <img src="./images/logo-dark.png" srcset="./images/logo-dark2x.png 2x" alt="">
                        </div>
                        <div class="invoice-head">
                            <div class="invoice-contact">
                                <span class="overline-title">Invoice To</span>
                                <div class="invoice-contact-info">
                                    <h4 class="title">Gregory Anderson</h4>
                                    <ul class="list-plain">
                                        <li><em class="icon ni ni-map-pin-fill fs-18px"></em><span>House #65, 4328
                                                Marion Street<br>Newbury, VT 05051</span></li>
                                        <li><em class="icon ni ni-call-fill fs-14px"></em><span>+012 8764 556</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="invoice-desc">
                                <h3 class="title">Invoice</h3>
                                <ul class="list-plain">
                                    <li class="invoice-id"><span>Invoice ID</span>:<span>66K5W3</span></li>
                                    <li class="invoice-date"><span>Date</span>:<span>26 Jan, 2020</span></li>
                                </ul>
                            </div>
                        </div><!-- .invoice-head -->
                        <div class="invoice-bills">
                            <div class="table-responsive">
                                
                            </div>
                        </div><!-- .invoice-bills -->
                    </div>
        </div>
    </div>
    <script>
        function printPromot() {
            window.print();
        }
    </script>
</body>

</html>
