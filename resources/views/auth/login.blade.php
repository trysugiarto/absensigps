<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <meta name="theme-color" content="#233E86">

    <link rel="manifest" href="/manifest.json">

    <title>E-Absensi</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/icon/192x192.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/inc/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        *{
            box-sizing:border-box;
        }

        html,
        body{
            margin:0;
            padding:0;
            width:100%;
            min-height:100vh;
            overflow-x:hidden;
            background:#233E86;
            font-family:Arial,sans-serif;
        }

        body{
            background:#233E86;
        }

        .login-page{
            width:100%;
            min-height:100vh;
            background:#233E86;

            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;

            position:relative;

            padding:20px;
        }

        .login-header{
            width:100%;

            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;

            text-align:center;

            position:absolute;
            top:38%;
            left:50%;
            transform:translate(-50%, -50%);
        }

        .login-logo{
            width:145px;
            margin-bottom:40px;
        }

        .login-title{
            color:#ffffff;
            font-size:42px;
            font-weight:800;
            margin:0;
            line-height:1.2;
            margin-bottom:30px;
        }

        .login-subtitle{
            color:#ffffff;
            font-size:20px;
            font-weight:700;
            margin-top:8px;
        }

        .login-form{
            width:100%;
            max-width:340px;

            position:absolute;
            left:50%;
            top:60%;
            transform:translateX(-50%);
        }

        .form-group{
            margin-bottom:15px;
        }

        .input-wrapper{
            position:relative;
            width:100%;
        }

        .input-icon{
            position:absolute;
            left:16px;
            top:50%;
            transform:translateY(-50%);
            color:#2563eb;
            font-size:23px;
            z-index:2;
        }

        .eye-icon{
            position:absolute;
            right:16px;
            top:50%;
            transform:translateY(-50%);
            color:#2563eb;
            font-size:23px;
            cursor:pointer;
            z-index:2;
        }

        .form-control{
            width:100%;
            height:50px;
            border-radius:10px;
            border:none;
            font-size:16px;
            padding-left:52px;
            padding-right:52px;
            background:#ffffff;

            box-shadow:0 2px 6px rgba(0,0,0,0.25);
        }

        .form-control:focus{
            outline:none;
            box-shadow:0 0 0 3px rgba(250,204,21,0.45);
        }

        .forgot{
            display:block;
            color:#ffffff;
            font-size:14px;
            margin:5px 0 15px;
            text-decoration:underline;
        }

        .btn-login{
            width:60%;
            height:40px;
            border:none;
            border-radius:8px;
            background:#F5C000;
            color:#233E86;
            font-size:14px;
            font-weight:800;

            display:block;
            margin:0 auto; /* membuat tombol center */

            box-shadow:0 3px 7px rgba(0,0,0,0.25);
        }

        .btn-login:active{
            transform:scale(0.98);
        }

        .footer-logo{
            position:absolute;
            bottom:18px;
            left:50%;
            transform:translateX(-50%);

            display:flex;
            justify-content:center;
            align-items:center;
            gap:10px;
        }

        .footer-logo img{
            width:40px;
            height:40px;
            object-fit:contain;
        }

        .footer-logo span{
            color:#F5C000;
            font-size:14px;
            font-weight:800;
            white-space:nowrap;
        }

        .alert{
            border-radius:12px;
            font-size:14px;
            width:100%;
            margin-bottom:15px;
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-header">

        <img src="/assets/img/login/fingerlocation.png"
     class="login-logo"
     alt="Logo">

        <h1 class="login-title">
            E-Absensi
        </h1>

        <div class="login-subtitle">
            Silahkan Login
        </div>

    </div>

    <form action="{{ route('proseslogin') }}"
          method="POST"
          class="login-form">

        @csrf

        @if(Session::has('warning'))
            <div class="alert alert-danger">
                {{ Session::get('warning') }}
            </div>
        @endif

        <div class="form-group">

            <div class="input-wrapper">

                <ion-icon name="person-outline"
                          class="input-icon"></ion-icon>

                <input type="text"
                       name="nik"
                       class="form-control"
                       placeholder="NIK"
                       autocomplete="off"
                       required>

            </div>

        </div>

        <div class="form-group">

            <div class="input-wrapper">

                <ion-icon name="key-outline"
                          class="input-icon"></ion-icon>

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Password"
                       autocomplete="off"
                       required>

                <ion-icon id="togglePassword"
                          name="eye-off-outline"
                          class="eye-icon"></ion-icon>

            </div>

        </div>

        <a href="#" class="forgot">
            Forgot Password?
        </a>

        <button type="submit"
                class="btn-login">
            Log in
        </button>

    </form>

   
    </div>

</div>

<script src="{{ asset('assets/js/lib/jquery-3.4.1.min.js') }}"></script>
<script src="{{ asset('assets/js/lib/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/lib/bootstrap.min.js') }}"></script>

<script type="module"
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js">
</script>

<script nomodule
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js">
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const password = document.getElementById("password");
    const toggle = document.getElementById("togglePassword");

    toggle.addEventListener("click", function () {

        if (password.type === "password") {

            password.type = "text";
            toggle.setAttribute("name", "eye-outline");

        } else {

            password.type = "password";
            toggle.setAttribute("name", "eye-off-outline");
        }
    });
});
</script>

<script>
if ('serviceWorker' in navigator) {

    navigator.serviceWorker.register('/sw.js')
        .then(function () {

            console.log('Service Worker registered');
        });
}
</script>

</body>
</html>