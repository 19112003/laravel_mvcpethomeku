<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pet Home')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #4e73df;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            /* BACKGROUND FULL IMAGE */
            background:
                linear-gradient(rgba(102, 102, 204, 0.7),
                    rgba(122, 102, 204, 0.7)),
                url("{{ asset('asset/image/Login1.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .auth-container {
            max-width: 400px;
            width: 100%;
            margin: auto;
        }

        .auth-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            background: #ffffff;
        }

        .auth-header {
            background: linear-gradient(135deg, var(--primary-color), #3a56c7);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .auth-logo {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .auth-body {
            padding: 30px;
        }

        /* ===== TOMBOL LOGIN & REGISTER (SAMA PERSIS) ===== */
        .btn-auth {
            padding: 14px 0;
            font-weight: 600;
            font-size: 16px;
            border-radius: 50px;
            /* OVAL */
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
        }

        .btn-primary:hover {
            background: #3a56c7;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(78, 115, 223, 0.4);
        }

        /* Input focus */
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .toggle-password {
            cursor: pointer;
        }

        .toggle-password:hover {
            background-color: #f5f8fa;
        }
    </style>

    @yield('styles')
</head>

<body>

    <div class="auth-container">
        <div class="auth-card">

            <!-- HEADER -->
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="fas fa-paw"></i>
                </div>
                <h4 class="mb-0">Pet Home</h4>
            </div>

            <!-- BODY -->
            <div class="auth-body">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

            </div>
