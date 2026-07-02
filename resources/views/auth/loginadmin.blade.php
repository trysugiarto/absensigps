<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Login</title>

    <link rel="stylesheet" href="{{ asset('tabler/dist/css/tabler.min.css') }}">

    <style>
        body{
            background:#f4f6fa;
            min-height:100vh;
            overflow:hidden;
        }

        .login-wrapper{
            min-height:100vh;
        }

        .left-panel{
            background:#f8fafc;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            padding:40px;
            border-right:1px solid #e9ecef;
        }

        .left-panel img{
            max-width:100%;
            max-height:450px;
            margin-top:20px;
        }

        .left-panel h1{
            font-size:42px;
            font-weight:700;
            color:#206bc4;
            margin-bottom:10px;
        }

        .left-panel p{
            font-size:18px;
            color:#6c757d;
        }

        .right-panel{
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px;
        }

        .login-card{
            width:100%;
            max-width:420px;
            border:none;
            border-radius:16px;
            box-shadow:0 10px 35px rgba(0,0,0,.08);
        }

        .card-title{
            font-weight:700;
            color:#206bc4;
        }

        .password-toggle{
            cursor:pointer;
            user-select:none;
            font-size:18px;
        }

        @media(max-width:991px){
            .left-panel{
                display:none !important;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row login-wrapper">

        <!-- Panel Kiri -->
        <div class="col-lg-7 d-none d-lg-flex left-panel">

            <h1>E-ABSENSI</h1>

            <p>Sistem Informasi Presensi Karyawan</p>

            <img src="{{ asset('tabler/static/illustrations/dark/mobile-computer.png') }}"
                 class="img-fluid"
                 alt="Mobile Computer">

        </div>

        <!-- Panel Kanan -->
        <div class="col-lg-5 right-panel">

            <div class="card login-card">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
    <h2 class="card-title">
        Login to your account
    </h2>
@if(Session::has('danger'))
<div
     style="
        background:#fff3cd;
        border:1px solid #ffc107;
        color:#856404;
        border-radius:8px;
        padding:12px;
        margin-bottom:15px;
        text-align:center;">

    <strong>{{ Session::get('danger') }}</strong>

</div>
@endif

    <p class="text-muted">
        Administrator Login
    </p>
</div>

<form action="/prosesloginadmin" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Masukkan Email"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Password
                            </label>

                            <div class="input-group">

                                <input type="password"
                                        id="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Masukkan Password"
                                       required>

                                <span class="input-group-text">
                                    <span id="eyeIcon"
                                          class="password-toggle"
                                          onclick="togglePassword()">
                                        👁️
                                    </span>
                                </span>

                            </div>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Sign In
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>

<script>
function togglePassword() {

    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if(password.type === 'password'){
        password.type = 'text';
        eyeIcon.innerHTML = '🙈';
    }else{
        password.type = 'password';
        eyeIcon.innerHTML = '👁️';
    }

}
</script>

<script src="{{ asset('tabler/dist/js/tabler.min.js') }}"></script>

</body>
</html>
