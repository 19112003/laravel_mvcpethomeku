@extends('layout.app')

@section('title', 'Edit Admin - Pet Home')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 text-gray-800 mb-0">
            <i class="fas fa-user-edit me-2"></i>Edit Admin: {{ $user->name }}
        </h2>
        <div class="btn-group">
            <a href="{{ route('users.show', $user->id) }}" class="btn btn-info">
                <i class="fas fa-eye me-1"></i> Detail
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-10">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Informasi Admin</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('users.update', $user->id) }}" id="editUserForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-1"></i> Nama Lengkap
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $user->name) }}"
                                    placeholder="Masukkan nama lengkap" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i> Email Address
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $user->email) }}"
                                    placeholder="Masukkan email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="role" class="form-label">
                                <i class="fas fa-user-tag me-1"></i> Role
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role"
                                required>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin
                                </option>
                                <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>
                                    Customer</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <span class="text-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Jika mengubah role menjadi Customer, user tidak akan muncul di halaman Admin Management
                                </span>
                            </div>
                        </div>

                        <div class="card border-left-warning mb-4">
                            <div class="card-body">
                                <h6 class="card-title text-warning">
                                    <i class="fas fa-key me-2"></i>Ubah Password (Opsional)
                                </h6>
                                <p class="card-text small text-muted">
                                    Kosongkan field password jika tidak ingin mengubah password.
                                </p>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">Password Baru</label>
                                        <div class="input-group">
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror" id="password"
                                                name="password" placeholder="Minimal 8 karakter">
                                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation" class="form-label">Konfirmasi Password
                                            Baru</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password_confirmation"
                                                name="password_confirmation" placeholder="Ulangi password baru">
                                            <button class="btn btn-outline-secondary" type="button"
                                                id="toggleConfirmPassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div id="passwordMatch" class="form-text"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <span class="text-danger">*</span> Menandakan field wajib diisi
                            </div>
                            <div class="btn-group">
                                <button type="reset" class="btn btn-outline-secondary" id="resetBtn">
                                    <i class="fas fa-undo me-1"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save me-1"></i> Update Admin
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-10">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary me-auto">
                        <i class="fas fa-user-circle me-1"></i> Profil Saat Ini
                    </h6>
                    <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                </div>
                <div class="card-body text-center">
                    <div class="avatar-profile mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                            style="width: 80px; height: 80px; font-size: 2rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    <h5>{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>

                    <div class="border-top pt-3">
                        <div class="row text-center">
                            <div class="col-6 border-end">
                                <div class="text-gray-500 small">Pets</div>
                                <div class="h6 font-weight-bold">{{ $user->pets->count() }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-gray-500 small">Transaksi</div>
                                <div class="h6 font-weight-bold">{{ $user->transaksis->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <small class="text-muted">
                        Terakhir update: {{ $user->updated_at->format('d M Y H:i') }}
                    </small>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-1"></i> Perubahan Terakhir
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-calendar-plus text-primary me-2"></i>
                            <span class="small">Dibuat: {{ $user->created_at->format('d M Y H:i') }}</span>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-calendar-check text-success me-2"></i>
                            <span class="small">Terakhir update: {{ $user->updated_at->format('d M Y H:i') }}</span>
                        </li>
                        <li>
                            <i class="fas fa-clock text-info me-2"></i>
                            <span class="small">Durasi aktif: {{ $user->created_at->diffForHumans() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPasswordInput = document.getElementById('password_confirmation');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' :
                        '<i class="fas fa-eye-slash"></i>';
                });
            }

            if (toggleConfirmPassword && confirmPasswordInput) {
                toggleConfirmPassword.addEventListener('click', function() {
                    const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' :
                        'password';
                    confirmPasswordInput.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' :
                        '<i class="fas fa-eye-slash"></i>';
                });
            }

            // Password match validation
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('password_confirmation');
            const passwordMatch = document.getElementById('passwordMatch');

            function checkPasswordMatch() {
                if (password && confirmPassword && password.value && confirmPassword.value) {
                    if (password.value === confirmPassword.value) {
                        passwordMatch.innerHTML =
                            '<i class="fas fa-check-circle text-success me-1"></i> Password cocok';
                        passwordMatch.className = 'form-text text-success';
                    } else {
                        passwordMatch.innerHTML =
                            '<i class="fas fa-times-circle text-danger me-1"></i> Password tidak cocok';
                        passwordMatch.className = 'form-text text-danger';
                    }
                } else if (passwordMatch) {
                    passwordMatch.innerHTML = '';
                }
            }

            if (password && confirmPassword) {
                password.addEventListener('input', checkPasswordMatch);
                confirmPassword.addEventListener('input', checkPasswordMatch);
            }

            // Form validation
            const form = document.getElementById('editUserForm');
            const submitBtn = document.getElementById('submitBtn');
            const resetBtn = document.getElementById('resetBtn');

            if (form) {
                form.addEventListener('submit', function(e) {
                    if (!form.checkValidity()) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                    form.classList.add('was-validated');
                });
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    if (confirm('Anda yakin ingin mereset form? Semua perubahan akan hilang.')) {
                        form.reset();
                        form.classList.remove('was-validated');
                        if (passwordMatch) passwordMatch.innerHTML = '';
                    }
                });
            }

            // Role change warning
            const roleSelect = document.getElementById('role');
            const originalRole = '{{ $user->role }}';

            if (roleSelect) {
                roleSelect.addEventListener('change', function() {
                    if (this.value !== originalRole) {
                        if (this.value === 'customer') {
                            if (!confirm(
                                    'Mengubah role ke Customer akan membuat user ini tidak muncul di halaman Admin Management. Lanjutkan?'
                                    )) {
                                this.value = originalRole;
                            }
                        } else if (this.value === 'admin') {
                            if (!confirm(
                                    'Mengubah role ke Admin akan memberikan akses penuh ke sistem. Lanjutkan?'
                                    )) {
                                this.value = originalRole;
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
