<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Toko Online</title>

    <!-- ✅ FAVICON (PASTI MUNCUL DI TAB) -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="shortcut icon" href="https://g.top4top.io/p_3776z3u0u1.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #2f3542;
            height: 100vh;
        }

        .login-box {
            width: 350px;
            margin: auto;
            margin-top: 100px;
            text-align: center;
        }

        .login-title {
            color: white;
            margin-bottom: 20px;
        }

        .logo-img {
            width: 70px;
            margin-bottom: 10px;
        }

        .input-group-text {
            background-color: #28a745;
            color: white;
            border: none;
        }

        .input-group.password .input-group-text {
            background-color: #f39c12;
        }

        .form-control {
            border: none;
        }

        .btn-login {
            background-color: #28a745;
            color: white;
        }

        .btn-forgot {
            background-color: #3b5998;
            color: white;
        }

        .divider {
            border-top: 1px solid #aaa;
            margin: 20px 0;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="login-title">
        <h4>
            <span style="color:#00d1b2;">■</span>
            <span style="color:#f39c12;">■</span>
            Matrix <b>Admin</b>
        </h4>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/backend/login">
        @csrf

        <!-- Email -->
        <div class="input-group mb-3">
            <span class="input-group-text">
                <i class="fa fa-user"></i>
            </span>
            <input type="text" name="email" class="form-control" placeholder="Masukkan Email">
        </div>

        <!-- Password -->
        <div class="input-group mb-3 password">
            <span class="input-group-text">
                <i class="fa fa-pencil"></i>
            </span>
            <input type="password" name="password" class="form-control" placeholder="Masukkan Password">
        </div>

        <div class="divider"></div>

        <div class="d-flex justify-content-between">
            <a href="#" class="btn btn-forgot btn-sm">
                <i class="fa fa-lock"></i> Lost password?
            </a>

            <button type="submit" class="btn btn-login btn-sm px-4">
                Login
            </button>
        </div>

    </form>

</div>

</body>
</html>