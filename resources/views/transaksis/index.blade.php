@extends('layout.app')

@section('title', 'Transaksi - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-shopping-cart me-2"></i>Transaksi
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('transaksis.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Transaksi
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Transaksi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $transaksis->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Selesai</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $transaksis->where('status', 'selesai')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Pending</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $transaksis->where('status', 'pending')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Batal</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $transaksis->where('status', 'batal')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter dan Search -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('transaksis.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="user_id" class="form-label">Customer</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">Semua Customer</option>
                            @foreach(\App\Models\User::where('role', 'customer')->get() as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="service_id" class="form-label">Layanan</label>
                        <select class="form-select" id="service_id" name="service_id">
                            <option value="">Semua Layanan</option>
                            @foreach(\App\Models\Service::all() as $service)
                                <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->nama_service }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Date Range dan Quick Stats -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-calendar"></i>
                            </span>
                            <input type="date" class="form-control" id="dateFrom" value="{{ date('Y-m-01') }}">
                            <span class="input-group-text">s/d</span>
                            <input type="date" class="form-control" id="dateTo" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row text-center">
                            <div class="col">
                                <h5 class="text-success mb-0">
                                    Rp {{ number_format($transaksis->where('status', 'selesai')->sum('total_harga'), 0, ',', '.') }}
                                </h5>
                                <small class="text-muted">Total Pendapatan</small>
                            </div>
                            <div class="col">
                                <h5 class="text-primary mb-0">
                                    Rp {{ number_format($transaksis->avg('total_harga'), 0, ',', '.') }}
                                </h5>
                                <small class="text-muted">Rata-rata Transaksi</small>
                            </div>
                            <div class="col">
                                <h5 class="text-info mb-0">
                                    {{ $transaksis->unique('user_id')->count() }}
                                </h5>
                                <small class="text-muted">Customer Aktif</small>
                            </div>
                            <div class="col">
                                <h5 class="text-warning mb-0">
                                    {{ $transaksis->unique('service_id')->count() }}
                                </h5>
                                <small class="text-muted">Layanan Terjual</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Daftar Transaksi
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $transaksi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</strong>
                            <div class="small text-muted">
                                {{ $transaksi->created_at->format('d/m/Y H:i') }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-2">
                                    <div style="
                                        width: 32px;
                                        height: 32px;
                                        background: linear-gradient(135deg, var(--primary-color), #3a56c7);
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        color: white;
                                        font-size: 0.9rem;
                                        font-weight: bold;
                                    ">
                                        {{ strtoupper(substr($transaksi->user->name, 0, 1)) }}
                                    </div>
                                </div>
                                <div>
                                    <div>{{ $transaksi->user->name }}</div>
                                    <small class="text-muted">{{ $transaksi->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>{{ $transaksi->service->nama_service }}</div>
                            <small class="text-muted">
                                Rp {{ number_format($transaksi->service->harga, 0, ',', '.') }}
                            </small>
                        </td>
                        <td>
                            {{ $transaksi->tanggal_order->format('d/m/Y') }}
                            <div class="small text-muted">
                                {{ $transaksi->tanggal_order->format('H:i') }}
                            </div>
                        </td>
                        <td>
                            <strong class="text-success">
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>
                            @if($transaksi->status == 'pending')
                                <span class="badge bg-warning status-badge">
                                    <i class="fas fa-clock me-1"></i>Pending
                                </span>
                            @elseif($transaksi->status == 'selesai')
                                <span class="badge bg-success status-badge">
                                    <i class="fas fa-check-circle me-1"></i>Selesai
                                </span>
                            @else
                                <span class="badge bg-danger status-badge">
                                    <i class="fas fa-times-circle me-1"></i>Batal
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('transaksis.show', $transaksi->id) }}" 
                                   class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('transaksis.edit', $transaksi->id) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-primary dropdown-toggle" 
                                        data-bs-toggle="dropdown" title="Ubah Status">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <form action="{{ route('transaksis.updateStatus', $transaksi->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" name="status" value="pending" 
                                                class="dropdown-item {{ $transaksi->status == 'pending' ? 'active' : '' }}">
                                            <i class="fas fa-clock me-2"></i>Pending
                                        </button>
                                        <button type="submit" name="status" value="selesai" 
                                                class="dropdown-item {{ $transaksi->status == 'selesai' ? 'active' : '' }}">
                                            <i class="fas fa-check-circle me-2"></i>Selesai
                                        </button>
                                        <button type="submit" name="status" value="batal" 
                                                class="dropdown-item {{ $transaksi->status == 'batal' ? 'active' : '' }}">
                                            <i class="fas fa-times-circle me-2"></i>Batal
                                        </button>
                                    </form>
                                </div>
                                <form action="{{ route('transaksis.destroy', $transaksi->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            title="Hapus" onclick="return confirm('Apakah Anda yakin?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                <h5>Tidak ada data transaksi</h5>
                                <p>Tambahkan transaksi pertama Anda</p>
                                <a href="{{ route('transaksis.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Tambah Transaksi
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="5" class="text-end"><strong>Total:</strong></td>
                        <td colspan="3">
                            <strong class="text-success">
                                Rp {{ number_format($transaksis->sum('total_harga'), 0, ',', '.') }}
                            </strong>
                            <small class="text-muted ms-2">
                                ({{ $transaksis->count() }} transaksi)
                            </small>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($transaksis->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Menampilkan {{ $transaksis->firstItem() }} sampai {{ $transaksis->lastItem() }} dari {{ $transaksis->total() }} data
            </div>
            <nav aria-label="Page navigation">
                {{ $transaksis->links() }}
            </nav>
        </div>
        @endif
    </div>
</div>


@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto submit filter on select change
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('user_id').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('service_id').addEventListener('change', function() {
            this.form.submit();
        });
        
        // Date range filtering
        const dateFrom = document.getElementById('dateFrom');
        const dateTo = document.getElementById('dateTo');
        
        if (dateFrom && dateTo) {
            dateFrom.addEventListener('change', filterByDate);
            dateTo.addEventListener('change', filterByDate);
        }
        
        function filterByDate() {
            const from = dateFrom.value;
            const to = dateTo.value;
            
            if (from && to) {
                // Filter logic would go here
                // For now, just reload with query parameters
                window.location.href = `{{ route('transaksis.index') }}?date_from=${from}&date_to=${to}`;
            }
        }
        
        // Quick status update confirmation
        const statusForms = document.querySelectorAll('.dropdown-menu form');
        statusForms.forEach(form => {
            const buttons = form.querySelectorAll('button[type="submit"]');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const newStatus = this.value;
                    const currentStatus = this.closest('tr').querySelector('.status-badge').textContent.trim();
                    
                    if (newStatus !== currentStatus.toLowerCase()) {
                        const confirmMessage = `Ubah status transaksi menjadi ${newStatus}?`;
                        if (!confirm(confirmMessage)) {
                            e.preventDefault();
                        }
                    } else {
                        e.preventDefault();
                        alert('Status sudah sama');
                    }
                });
            });
        });
    });
</script>
@endsection

@section('styles')
<style>
    .status-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .avatar-sm {
        min-width: 32px;
    }
    
    .dropdown-menu form {
        margin: 0;
        padding: 0;
    }
    
    .dropdown-menu .dropdown-item {
        cursor: pointer;
    }
    
    .dropdown-menu .dropdown-item.active {
        background-color: var(--primary-color);
        color: white;
    }
    
    .table tfoot {
        background-color: #f8f9fa;
        font-weight: bold;
    }
    
    .btn-group .btn {
        margin-right: 2px;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
    }
</style>
@endsection