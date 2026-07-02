<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>E-Absensi Panel</title>
    <link rel="icon" type="image/svg+xml"
      href="{{ asset('tabler/dist/img/fingerloc.svg') }}">

    <link href="{{ asset('tabler/dist/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('tabler/dist/css/tabler-vendors.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

    <style>
        .navbar-vertical{
            width:260px !important;
            background:#182433 !important;
        }

        .navbar-brand{
            color:#fff !important;
            font-weight:bold;
        }

        .navbar-dark .nav-link:hover,
        .navbar-dark .nav-link.active{
            color:#fff;
            background:rgba(255,255,255,.08);
            border-radius:8px;
        }

        .page{
            min-height:100vh;
        }

        .page-wrapper{
            display:flex;
            flex-direction:column;
            min-height:100vh;
        }

        .page-body{
            flex:1;
        }
    </style>

</head>
<body>

<div class="page">

    @include('layouts.admin.sidebar')

    <div class="page-wrapper">

        @include('layouts.admin.header')

        <div class="page-body flex-fill">
            <div class="container-xl">
                @yield('content')
            </div>
        </div>

        <div class="mt-auto">
            @include('layouts.admin.footer')
        </div>

    </div>

</div> <!-- penutup div.page -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('tabler/dist/js/tabler.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>


@stack('myscript')

@yield('modal')

</body>
</html>