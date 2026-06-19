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

    <!-- ICON -->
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

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: #1d3b8b;
            font-family: Arial, sans-serif;
        }

        #appCapsule {
            padding-bottom: 90px;
        }

        /* ==================================
           PROFILE
        ================================== */

        .profile-card {
            background: #ffffff;
            margin: 15px;
            padding: 15px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.10);
        }

        .profile-img {
            width: 90px;
            height: 90px;
            border-radius: 15px;
            object-fit: cover;
            border: 3px solid #1d4ed8;
            box-shadow: 0 4px 10px rgba(0,0,0,.15);
        }

        .profile-right {
            margin-left: 15px;
        }

        .profile-right h4 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #111827;
        }

        .profile-right span {
            font-size: 14px;
            color: #6b7280;
        }

        /* ==================================
           CLOCK
        ================================== */

        .clock-card {
            background: #ffffff;
            margin: 15px;
            padding: 20px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.10);
        }

        .tanggal {
            font-size: 14px;
            color: #6b7280;
        }

        .jam {
            font-size: 38px;
            font-weight: bold;
            color: #1d4ed8;
            margin: 10px 0;
        }

        .jadwal {
            font-size: 14px;
            color: #374151;
        }

        /* ==================================
           MENU ABSENSI
        ================================== */

        .absen-row {
            display: flex;
            gap: 10px;
            margin: 15px;
        }

        .btn-masuk,
        .btn-pulang {
            flex: 1;
            padding: 18px;
            border-radius: 18px;
            text-align: center;
            text-decoration: none;
            color: #ffffff !important;
            font-weight: bold;
        }

        .btn-masuk {
            background: #22c55e;
        }

        .btn-pulang {
            background: #ef4444;
        }

        .btn-masuk ion-icon,
        .btn-pulang ion-icon {
            display: block;
            font-size: 28px;
            margin-bottom: 5px;
        }

        /* ==================================
           HISTORY
        ================================== */

        .history-title {
            margin: 15px;
            color: #ffffff;
            font-size: 18px;
            font-weight: bold;
        }

        .history-box {
            background: #ffffff;
            margin: 15px;
            padding: 10px;
            border-radius: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,.10);
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eeeeee;
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-date {
            font-size: 14px;
            color: #111827;
        }

        /* ==================================
           BADGE
        ================================== */

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            color: #ffffff;
            font-size: 12px;
        }

        .badge-success {
            background: #22c55e;
        }

        .badge-danger {
            background: #ef4444;
        }

        .badge-warning {
            background: #f59e0b;
        }

        img {
            max-width: 100%;
            height: auto;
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</html>
