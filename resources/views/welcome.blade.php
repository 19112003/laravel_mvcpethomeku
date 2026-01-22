<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Home - Welcome</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;

            /* BACKGROUND GAMBAR FULL LAYAR */
            background:
                linear-gradient(rgba(102, 126, 234, 0.75),
                    rgba(118, 75, 162, 0.75)),
                url("{{ asset('asset/image/Login2.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .welcome-container {
            background-color: rgb(255, 255, 255);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(20, 35, 104, 0.2);
            padding: 40px;
            margin-top: 100px;
        }

        .welcome-title {
            color: #4e73df;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .btn-welcome {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .btn-login {
            background: linear-gradient(135deg, #4e73df 0%, #4e73df 100%);
            color: #4e73df(2, 2, 2);
            border: none;
        }

        .btn-register {
            background: linear-gradient(135deg, #4e73df 0%, #4e73df 100%);
            color: #4e73df(2, 2, 2);
            border: none;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(78, 115, 223, 0.3);
        }

        .btn-register:hover {
            background-color: #4e73df;
            color: #4e73df(42, 76, 227);
            transform: translateY(-3px);
        }

        .pet-icon {
            font-size: 5rem;
            color: #4e73df;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="welcome-container text-center">
                    <div class="pet-icon">
                        <i class="fas fa-paw"></i>
                    </div>

                    <h1 class="welcome-title">Welcome to Pet Home</h1>
                    <p class="lead mb-4">
                        Manage your pets, services, and transactions all in one place.
                        The perfect solution for pet care businesses.
                    </p>

                    <div class="d-grid gap-3 d-md-block">
                        <a href="{{ route('login') }}" class="btn btn-welcome btn-login me-md-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-welcome btn-register">
                            <i class="fas fa-sign-in-alt me-2"></i>Register
