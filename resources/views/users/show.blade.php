@extends('layout.app')

@section('title', 'Detail Admin - Pet Home')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 text-gray-800 mb-0">
            <i class="fas fa-user-circle me-2"></i>Detail Admin
        </h2>
        <div class="btn-group">
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Profil Admin</h6>
                    <span class="badge bg-primary rounded-pill">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <div class="avatar-profile">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                style="width: 120px; height: 120px; font-size: 3rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        </div>
                        <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-3">
                            <i class="fas fa-envelope me-1"></i> {{ $user->email }}
                        </p>
                        <span class="badge bg-success rounded-pill">
                            <i class="fas fa-check-circle me-1"></i> Aktif
                        </span>
                    </div>

                    <div class="border-top pt-3">
                        <div class="row text-center">
                            <div class="col-6 border-end">
                                <div class="text-gray-500 small">Total Pets</div>
                                <div class="h5 font-weight-bold">{{ $user->pets->count() }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-gray-500 small">Total Transaksi</div>
                                <div class="h5 font-weight-bold">{{ $user->transaksis->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <small class="text-muted">
                        Bergabung sejak {{ $user->created_at->format('d M Y') }}
                    </small>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="mailto:{{ $user->email }}" class="btn btn-outline-primary">
                            <i class="fas fa-envelope me-2"></i> Kirim Email
                        </a>
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-2"></i> Hapus Admin
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Information -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <ul class="nav nav-tabs card-header-tabs" id="profileTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info"
                                type="button" role="tab">
                                <i class="fas fa-info-circle me-1"></i> Informasi
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pets-tab" data-bs-toggle="tab" data-bs-target="#pets"
                                type="button" role="tab">
                                <i class="fas fa-dog me-1"></i> Pets
                                <span class="badge bg-primary ms-1">{{ $user->pets->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="transactions-tab" data-bs-toggle="tab"
                                data-bs-target="#transactions" type="button" role="tab">
                                <i class="fas fa-shopping-cart me-1"></i> Transaksi
                                <span class="badge bg-primary ms-1">{{ $user->transaksis->count() }}</span>
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="profileTabContent">
                        <!-- Informasi Tab -->
                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <th width="40%"><i class="fas fa-user me-2"></i>Nama Lengkap</th>
                                            <td>{{ $user->name }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-envelope me-2"></i>Email</th>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-user-tag me-2"></i>Role</th>
                                            <td>
                                                <span class="badge bg-primary">
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <th width="40%"><i class="fas fa-calendar-plus me-2"></i>Tanggal Dibuat</th>
                                            <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-calendar-check me-2"></i>Terakhir Diupdate</th>
                                            <td>{{ $user->updated_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-user-check me-2"></i>Status</th>
                                            <td>
                                                <span class="badge bg-success">Aktif</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Pets Tab -->
                        <div class="tab-pane fade" id="pets" role="tabpanel">
                            @if ($user->pets->isEmpty())
                                <div class="text-center py-5">
                                    <i class="fas fa-dog fa-3x text-gray-300 mb-3"></i>
                                    <h5 class="text-gray-600">Belum ada pets</h5>
                                    <p class="text-gray-500">Admin ini belum memiliki pets</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Jenis</th>
                                                <th>Ras</th>
                                                <th>Usia</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($user->pets as $pet)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('pets.show', $pet->id) }}"
                                                            class="text-decoration-none">
                                                            {{ $pet->name ?? 'Unnamed' }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $pet->type ?? '-' }}</td>
                                                    <td>{{ $pet->breed ?? '-' }}</td>
                                                    <td>{{ $pet->age ?? '?' }} tahun</td>
                                                    <td>
                                                        <span class="badge bg-info">Terdaftar</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <!-- Transactions Tab -->
                        <div class="tab-pane fade" id="transactions" role="tabpanel">
                            @if ($user->transaksis->isEmpty())
                                <div class="text-center py-5">
                                    <i class="fas fa-shopping-cart fa-3x text-gray-300 mb-3"></i>
                                    <h5 class="text-gray-600">Belum ada transaksi</h5>
                                    <p class="text-gray-500">Admin ini belum melakukan transaksi</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>Kode</th>
                                                <th>Tanggal</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($user->transaksis as $transaksi)
                                                @php
                                                    $statusClass =
                                                        [
                                                            'pending' => 'warning',
                                                            'completed' => 'success',
                                                            'cancelled' => 'danger',
                                                        ][$transaksi->status ?? 'pending'] ?? 'secondary';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('transaksis.show', $transaksi->id) }}"
                                                            class="text-decoration-none">
                                                            {{ $transaksi->transaction_code ?? 'TRX-' . $transaksi->id }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $transaksi->created_at->format('d M Y') }}</td>
                                                    <td class="text-nowrap">Rp
                                                        {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $statusClass }}">
                                                            {{ ucfirst($transaksi->status ?? 'pending') }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i> Hapus Admin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus admin <strong>{{ $user->name }}</strong>?</p>
                    <div class="alert alert-danger small">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Peringatan:</strong> Tindakan ini akan menghapus semua data terkait admin ini termasuk pets
                        dan transaksi.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab activation
            const triggerTabList = [].slice.call(document.querySelectorAll('#profileTab button'))
            triggerTabList.forEach(function(triggerEl) {
                const tabTrigger = new bootstrap.Tab(triggerEl)

                triggerEl.addEventListener('click', function(event) {
                    event.preventDefault()
                    tabTrigger.show()
                })
            });
        });
    </script>
@endsection
