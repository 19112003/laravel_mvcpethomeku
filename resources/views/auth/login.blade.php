@extends('layout.auth')

@section('title', 'Login - Pet Home')

@section('content')
    <h4 class="text-center mb-3 fw-bold text-primary">
        Welcome Back 👋
    </h4>
    <p class="text-center text-muted mb-4">
        Silakan login ke akun Anda
    </p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">
            Login
        </button>
    </form>

    <div class="text-center mt-3">
        Belum punya akun?
        <a href="{{ route('register') }}">Register</a>
    </div>
@endsection
