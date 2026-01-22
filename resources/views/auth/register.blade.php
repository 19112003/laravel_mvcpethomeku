@extends('layout.auth')

@section('title', 'Register - Pet Home')

@section('content')
    <div class="text-center mb-4">
        <h4 class="text-dark">
            <i class="fas fa-user-plus me-2"></i>Create Account
        </h4>
        <p class="text-muted">Join Pet Home today</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name') }}" placeholder="Enter your full name" required>
            </div>
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-envelope"></i>
                </span>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
            </div>
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Create a password" required>
                <button class="btn btn-outline-secondary toggle-password" type="button" toggle="#password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Minimum 8 characters with letters and numbers</small>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                    placeholder="Confirm your password" required>
                <button class="btn btn-outline-secondary toggle-password" type="button" toggle="#password_confirmation">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
            <label class="form-check-label" for="terms">
                I agree to the <a href="#" class="text-decoration-none">Terms & Conditions</a>
            </label>
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary btn-auth">
                <i class="fas fa-user-plus me-2"></i>Create Account
            </button>
        </div>
    </form>

    <div class="text-center mt-3">
        <p class="mb-0">Already have an account?
            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                Login Here
            </a>
        </p>
    </div>
@endsection

@section('auth-footer')
    <div class="text-center">
        <a href="{{ route('login') }}" class="text-decoration-none">
            <i class="fas fa-sign-in-alt me-1"></i>Back to Login
        </a>
    </div>
@endsection

@section('styles')
    <style>
        .toggle-password {
            cursor: pointer;
        }

        .toggle-password:hover {
            background-color: #0c9eff;
        }

        .form-text {
            font-size: 0.85rem;
        }
    </style>
@endsection
