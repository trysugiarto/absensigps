<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <meta name="theme-color" content="#1d4ed8">

    <title>E-Absensi</title>

    <!-- PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <!-- Icon -->
    <link rel="icon"
          type="image/png"
          href="{{ asset('assets/img/favicon.png') }}">

    <link rel="apple-touch-icon"
          href="{{ asset('assets/img/icon/192x192.png') }}">

    <!-- CSS -->
    <link rel="stylesheet"
          href="{{ asset('assets/css/inc/bootstrap/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/inc/owl-carousel/owl.carousel.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/inc/owl-carousel/owl.theme.default.min.css') }}">

    <style>
        #appCapsule{
            padding-bottom:90px;
        }
    </style>

</head>

<body>

    @yield('header')

    <div id="appCapsule">
        @yield('content')
    </div>

    @include('layouts.bottomNav')

    @include('layouts.script')

    @stack('myscript')

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Service Worker -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js')
                .then(function () {
                    console.log('Service Worker Registered');
                })
                .catch(function (error) {
                    console.log('Service Worker Error:', error);
                });
        }
    </script>

</body>
</html>