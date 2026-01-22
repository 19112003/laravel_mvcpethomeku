@extends('layout.app')

@section('title', 'Edit Transaksi - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-edit me-2"></i>Edit Transaksi
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('transaksis.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <a href="{{ route('transaksis.show', $transaksi->id) }}" class="btn btn-info">
            <i class="fas fa-eye me-1"></i>Detail
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>Edit Transaksi #INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksis.update', $transaksi->id) }}" method="POST" id="editTransaksiForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Informasi Customer -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-user me-2"></i>Informasi Customer
                        </h6>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="user_id" class="form-label">
                                <i class="fas fa-users me-1"></i>Customer
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('user_id') is-invalid @enderror" 
                                    id="user_id" name="user_id" required>
                                <option value="">Pilih Customer...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ old('user_id', $transaksi->user_id) == $user->id ? 'selected' : '' }}
                                            data-email="{{ $user->email }}">
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-info-circle me-1"></i>Customer Terpilih
                            </label>
                            <div class="form-control bg-light">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs me-2">
                                        <div style="
                                            width: 24px;
                                            height: 24px;
                                            background: linear-gradient(135deg, var(--primary-color), #3a56c7);
                                            border-radius: 50%;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            color: white;
                                            font-size: 0.8rem;
                                            font-weight: bold;
                                        ">
                                            {{ strtoupper(substr($transaksi->user->name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small">{{ $transaksi->user->name }}</div>
                                        <div class="small text-muted">{{ $transaksi->user->email }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Layanan -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-concierge-bell me-2"></i>Informasi Layanan
                        </h6>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="service_id" class="form-label">
                                <i class="fas fa-list me-1"></i>Layanan
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('service_id') is-invalid @enderror" 
                                    id="service_id" name="service_id" required>
                                <option value="">Pilih Layanan...</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" 
                                            {{ old('service_id', $transaksi->service_id) == $service->id ? 'selected' : '' }}
                                            data-harga="{{ $service->harga }}">
                                        {{ $service->nama_service }} - Rp {{ number_format($service->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-info-circle me-1"></i>Layanan Terpilih
                            </label>
                            <div class="form-control bg-light">
                                <div class="small">
                                    <strong>{{ $transaksi->service->nama_service }}</strong><br>
                                    <span class="text-success">
                                        Rp {{ number_format($transaksi->service->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Detail Transaksi -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-file-invoice me-2"></i>Detail Transaksi
                        </h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_order" class="form-label">
                                <i class="fas fa-calendar me-1"></i>Tanggal Order
                                <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" class="form-control @error('tanggal_order') is-invalid @enderror" 
                                   id="tanggal_order" name="tanggal_order" 
                                   value="{{ old('tanggal_order', $transaksi->tanggal_order->format('Y-m-d\TH:i')) }}" required>
                            @error('tanggal_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-exchange-alt me-1"></i>Status
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="pending" {{ old('status', $transaksi->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="selesai" {{ old('status', $transaksi->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="batal" {{ old('status', $transaksi->status) == 'batal' ? 'selected' : '' }}>Batal</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Harga -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="base_price" class="form-label">
                                <i class="fas fa-tag me-1"></i>Harga Layanan
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="base_price" 
                                       name="base_price" readonly 
                                       value="{{ $transaksi->service->harga }}">
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="total_harga" class="form-label">
                                <i class="fas fa-calculator me-1"></i>Total Harga
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('total_harga') is-invalid @enderror" 
                                       id="total_harga" name="total_harga" 
                                       value="{{ old('total_harga', $transaksi->total_harga) }}" min="0" required>
                                @error('total_harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                Harga dapat disesuaikan jika ada diskon atau tambahan biaya
                            </small>
                        </div>
                    </div>
                    
                    <!-- Catatan -->
                    <div class="mb-4">
                        <label for="catatan" class="form-label">
                            <i class="fas fa-sticky-note me-1"></i>Catatan (Opsional)
                        </label>
                        <textarea class="form-control" id="catatan" name="catatan" 
                                  rows="3" placeholder="Catatan khusus untuk transaksi ini...">
                            {{ old('catatan') }}
                        </textarea>
                    </div>
                    
                    <!-- Perbandingan Perubahan -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-exchange-alt me-2"></i>Perbandingan Perubahan
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Data Sebelumnya:</h6>
                                    <ul class="list-unstyled small">
                                        <li><strong>Customer:</strong> {{ $transaksi->user->name }}</li>
                                        <li><strong>Layanan:</strong> {{ $transaksi->service->nama_service }}</li>
                                        <li><strong>Tanggal:</strong> {{ $transaksi->tanggal_order->format('d/m/Y H:i') }}</li>
                                        <li><strong>Status:</strong> 
                                            <span class="badge 
                                                @if($transaksi->status == 'pending') bg-warning
                                                @elseif($transaksi->status == 'selesai') bg-success
                                                @else bg-danger @endif">
                                                {{ ucfirst($transaksi->status) }}
                                            </span>
                                        </li>
                                        <li><strong>Total:</strong> Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Data Baru:</h6>
                                    <ul class="list-unstyled small">
                                        <li><strong>Customer:</strong> <span id="new-customer">{{ $transaksi->user->name }}</span></li>
                                        <li><strong>Layanan:</strong> <span id="new-service">{{ $transaksi->service->nama_service }}</span></li>
                                        <li><strong>Tanggal:</strong> <span id="new-date">{{ $transaksi->tanggal_order->format('d/m/Y H:i') }}</span></li>
                                        <li><strong>Status:</strong> 
                                            <span class="badge" id="new-status-badge">
                                                {{ ucfirst($transaksi->status) }}
                                            </span>
                                        </li>
                                        <li><strong>Total:</strong> <span id="new-total">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-secondary me-md-2" onclick="resetForm()">
                                    <i class="fas fa-redo me-1"></i>Reset Perubahan
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Informasi Invoice -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-receipt me-2"></i>Informasi Invoice
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3 text-center">
                    <div class="invoice-badge" style="
                        width: 80px;
                        height: 80px;
                        background: linear-gradient(135deg, var(--primary-color), #3a56c7);
                        border-radius: 15px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto;
                        color: white;
                        font-size: 1.5rem;
                        font-weight: bold;
                        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
                    ">
                        INV
                    </div>
                    <h4 class="mt-3 mb-0">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</h4>
                    <small class="text-muted">Invoice ID</small>
                </div>
                <table class="table table-sm">
                    <tr>
                        <th>Dibuat</th>
                        <td class="text-end">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diupdate</th>
                        <td class="text-end">{{ $transaksi->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status Saat Ini</th>
                        <td class="text-end">
                            @if($transaksi->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($transaksi->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Batal</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Statistik Transaksi -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Statistik
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Transaksi Customer:</span>
                        <strong>
                            {{ \App\Models\Transaksi::where('user_id', $transaksi->user_id)->count() }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Penggunaan Layanan:</span>
                        <strong>
                            {{ \App\Models\Transaksi::where('service_id', $transaksi->service_id)->count() }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Rata-rata Transaksi:</span>
                        <strong>
                            Rp {{ number_format(\App\Models\Transaksi::avg('total_harga'), 0, ',', '.') }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Transaksi Bulan Ini:</span>
                        <strong>
                            {{ \App\Models\Transaksi::whereMonth('created_at', now()->month)->count() }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Danger Zone -->
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Zona Berbahaya
                </h5>
            </div>
            <div class="card-body">
                <p class="text-danger mb-3 small">
                    <i class="fas fa-info-circle me-1"></i>
                    Tindakan ini akan menghapus transaksi secara permanen. Data tidak dapat dikembalikan.
                </p>
                <form action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" 
                      onsubmit="return confirmDelete()">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-trash me-1"></i>Hapus Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete() {
        return confirm(`Apakah Anda yakin ingin menghapus transaksi #INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}?\n\nTindakan ini tidak dapat dibatalkan!`);
    }
    
    function resetForm() {
        if (confirm('Apakah Anda yakin ingin mengembalikan semua perubahan?')) {
            document.getElementById('user_id').value = "{{ $transaksi->user_id }}";
            document.getElementById('service_id').value = "{{ $transaksi->service_id }}";
            document.getElementById('tanggal_order').value = "{{ $transaksi->tanggal_order->format('Y-m-d\TH:i') }}";
            document.getElementById('status').value = "{{ $transaksi->status }}";
            document.getElementById('total_harga').value = {{ $transaksi->total_harga }};
            updatePreviews();
        }
    }
    
    function updatePreviews() {
        const userSelect = document.getElementById('user_id');
        const serviceSelect = document.getElementById('service_id');
        const tanggalInput = document.getElementById('tanggal_order');
        const statusSelect = document.getElementById('status');
        const totalInput = document.getElementById('total_harga');
        
        // Update customer
        const selectedUser = userSelect.options[userSelect.selectedIndex];
        const customerName = selectedUser.value ? selectedUser.text.split('(')[0].trim() : '{{ $transaksi->user->name }}';
        document.getElementById('new-customer').textContent = customerName;
        
        // Update service
        const selectedService = serviceSelect.options[serviceSelect.selectedIndex];
        const serviceName = selectedService.value ? selectedService.text.split('-')[0].trim() : '{{ $transaksi->service->nama_service }}';
        document.getElementById('new-service').textContent = serviceName;
        
        // Update date
        if (tanggalInput.value) {
            const date = new Date(tanggalInput.value);
            const formattedDate = date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            document.getElementById('new-date').textContent = formattedDate;
        }
        
        // Update status
        const status = statusSelect.value;
        const statusText = statusSelect.options[statusSelect.selectedIndex].text;
        const badgeClass = {
            'pending': 'bg-warning',
            'selesai': 'bg-success',
            'batal': 'bg-danger'
        }[status];
        
        const statusBadge = document.getElementById('new-status-badge');
        statusBadge.className = `badge ${badgeClass}`;
        statusBadge.textContent = statusText;
        
        // Update total
        const total = parseInt(totalInput.value) || 0;
        document.getElementById('new-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
        
        // Update base price
        if (selectedService.value) {
            const basePrice = selectedService.getAttribute('data-harga');
            document.getElementById('base_price').value = basePrice;
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = ['user_id', 'service_id', 'tanggal_order', 'status', 'total_harga'];
        
        inputs.forEach(inputId => {
            const input = document.getElementById(inputId);
            if (input) {
                input.addEventListener('change', updatePreviews);
                input.addEventListener('input', updatePreviews);
            }
        });
        
        // Initialize previews
        updatePreviews();
    });
</script>
@endsection

@section('styles')
<style>
    .avatar-xs {
        min-width: 24px;
    }
    
    .invoice-badge {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color), #3a56c7);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 1.5rem;
        font-weight: bold;
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
    }
    
    .card.border-danger {
        border-width: 2px;
    }
    
    .form-control[readonly] {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
    
    .list-unstyled li {
        margin-bottom: 5px;
        padding-bottom: 5px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .list-unstyled li:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .table-sm th,
    .table-sm td {
        padding: 0.5rem;
    }
</style>
@endsection