@extends('layout.app')

@section('title', 'Tambah Transaksi - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-plus me-2"></i>Tambah Transaksi Baru
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>Form Transaksi
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksis.store') }}" method="POST" id="transaksiForm">
                    @csrf
                    
                    <!-- Informasi Customer -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-user me-2"></i>Informasi Customer
                        </h6>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="user_id" class="form-label">
                                <i class="fas fa-users me-1"></i>Pilih Customer
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('user_id') is-invalid @enderror" 
                                    id="user_id" name="user_id" required>
                                <option value="">Pilih Customer...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ old('user_id') == $user->id ? 'selected' : '' }}
                                            data-email="{{ $user->email }}"
                                            data-phone="{{ $user->phone ?? '-' }}">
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
                                <i class="fas fa-info-circle me-1"></i>Informasi Customer
                            </label>
                            <div class="form-control bg-light" id="customerInfo">
                                <small class="text-muted">Pilih customer untuk melihat informasi</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Layanan -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-concierge-bell me-2"></i>Pilih Layanan
                        </h6>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="service_id" class="form-label">
                                <i class="fas fa-list me-1"></i>Pilih Layanan
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('service_id') is-invalid @enderror" 
                                    id="service_id" name="service_id" required>
                                <option value="">Pilih Layanan...</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" 
                                            {{ old('service_id') == $service->id ? 'selected' : '' }}
                                            data-harga="{{ $service->harga }}"
                                            data-deskripsi="{{ $service->deskripsi }}">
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
                                <i class="fas fa-info-circle me-1"></i>Informasi Layanan
                            </label>
                            <div class="form-control bg-light" id="serviceInfo">
                                <small class="text-muted">Pilih layanan untuk melihat informasi</small>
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
                                   value="{{ old('tanggal_order', now()->format('Y-m-d\TH:i')) }}" required>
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
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="batal" {{ old('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Harga dan Total -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="base_price" class="form-label">
                                <i class="fas fa-tag me-1"></i>Harga Layanan
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="base_price" 
                                       name="base_price" readonly>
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
                                       value="{{ old('total_harga', 0) }}" min="0" required>
                                @error('total_harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                Harga dapat disesuaikan jika ada diskon atau tambahan biaya
                            </small>
                        </div>
                    </div>
                    
                    <!-- Additional Fields -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-edit me-2"></i>Informasi Tambahan
                        </h6>
                    </div>
                    
                    <div class="mb-3">
                        <label for="catatan" class="form-label">
                            <i class="fas fa-sticky-note me-1"></i>Catatan (Opsional)
                        </label>
                        <textarea class="form-control" id="catatan" name="catatan" 
                                  rows="3" placeholder="Catatan khusus untuk transaksi ini...">
                            {{ old('catatan') }}
                        </textarea>
                    </div>
                    
                    <!-- Invoice Preview -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-receipt me-2"></i>Preview Invoice
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted">RINGKASAN TRANSAKSI</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Customer:</td>
                                            <td id="invoice-customer">-</td>
                                        </tr>
                                        <tr>
                                            <td>Layanan:</td>
                                            <td id="invoice-service">-</td>
                                        </tr>
                                        <tr>
                                            <td>Tanggal:</td>
                                            <td id="invoice-date">{{ now()->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status:</td>
                                            <td>
                                                <span class="badge bg-warning" id="invoice-status">
                                                    Pending
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">RINCIAN BIAYA</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Harga Layanan:</td>
                                            <td class="text-end" id="invoice-base-price">Rp 0</td>
                                        </tr>
                                        <tr>
                                            <td>Total Harga:</td>
                                            <td class="text-end">
                                                <strong id="invoice-total">Rp 0</strong>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-redo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Simpan Transaksi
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
        <!-- Petunjuk -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Petunjuk
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0 small">
                    <li>Pastikan customer sudah terdaftar di sistem</li>
                    <li>Pilih layanan yang sesuai dengan kebutuhan customer</li>
                    <li>Tanggal order dapat disesuaikan dengan waktu transaksi</li>
                    <li>Status dapat diubah kapan saja setelah transaksi dibuat</li>
                    <li>Total harga otomatis mengikuti harga layanan</li>
                    <li>Catatan membantu melacak informasi penting transaksi</li>
                </ul>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Statistik Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Customer:</span>
                        <strong>{{ $users->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Layanan:</span>
                        <strong>{{ $services->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Rata-rata Harga:</span>
                        <strong>Rp {{ number_format($services->avg('harga'), 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Transaksi Hari Ini:</span>
                        <strong>{{ \App\Models\Transaksi::whereDate('created_at', today())->count() }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userSelect = document.getElementById('user_id');
        const serviceSelect = document.getElementById('service_id');
        const customerInfo = document.getElementById('customerInfo');
        const serviceInfo = document.getElementById('serviceInfo');
        const basePriceInput = document.getElementById('base_price');
        const totalHargaInput = document.getElementById('total_harga');
        const tanggalOrderInput = document.getElementById('tanggal_order');
        const statusSelect = document.getElementById('status');
        
        // Invoice preview elements
        const invoiceCustomer = document.getElementById('invoice-customer');
        const invoiceService = document.getElementById('invoice-service');
        const invoiceDate = document.getElementById('invoice-date');
        const invoiceStatus = document.getElementById('invoice-status');
        const invoiceBasePrice = document.getElementById('invoice-base-price');
        const invoiceTotal = document.getElementById('invoice-total');
        
        // Update customer info
        userSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const name = selectedOption.text.split('(')[0].trim();
                const email = selectedOption.getAttribute('data-email');
                const phone = selectedOption.getAttribute('data-phone') || '-';
                
                customerInfo.innerHTML = `
                    <div class="small">
                        <div><strong>${name}</strong></div>
                        <div>Email: ${email}</div>
                        <div>Telepon: ${phone}</div>
                    </div>
                `;
                
                invoiceCustomer.textContent = name;
            } else {
                customerInfo.innerHTML = '<small class="text-muted">Pilih customer untuk melihat informasi</small>';
                invoiceCustomer.textContent = '-';
            }
        });
        
        // Update service info and prices
        serviceSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const serviceName = selectedOption.text.split('-')[0].trim();
                const harga = parseInt(selectedOption.getAttribute('data-harga'));
                const deskripsi = selectedOption.getAttribute('data-deskripsi') || 'Tidak ada deskripsi';
                
                // Update service info
                serviceInfo.innerHTML = `
                    <div class="small">
                        <div><strong>${serviceName}</strong></div>
                        <div>Harga: Rp ${harga.toLocaleString('id-ID')}</div>
                        <div>Deskripsi: ${deskripsi.substring(0, 50)}${deskripsi.length > 50 ? '...' : ''}</div>
                    </div>
                `;
                
                // Update prices
                basePriceInput.value = harga;
                totalHargaInput.value = harga;
                
                // Update invoice preview
                invoiceService.textContent = serviceName;
                invoiceBasePrice.textContent = 'Rp ' + harga.toLocaleString('id-ID');
                invoiceTotal.textContent = 'Rp ' + harga.toLocaleString('id-ID');
            } else {
                serviceInfo.innerHTML = '<small class="text-muted">Pilih layanan untuk melihat informasi</small>';
                basePriceInput.value = '';
                totalHargaInput.value = 0;
                invoiceService.textContent = '-';
                invoiceBasePrice.textContent = 'Rp 0';
                invoiceTotal.textContent = 'Rp 0';
            }
        });
        
        // Update total harga when changed
        totalHargaInput.addEventListener('input', function() {
            const total = parseInt(this.value) || 0;
            invoiceTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        });
        
        // Update invoice date
        tanggalOrderInput.addEventListener('change', function() {
            const date = new Date(this.value);
            const formattedDate = date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            invoiceDate.textContent = formattedDate;
        });
        
        // Update invoice status
        statusSelect.addEventListener('change', function() {
            const status = this.value;
            const statusText = this.options[this.selectedIndex].text;
            const badgeClass = {
                'pending': 'bg-warning',
                'selesai': 'bg-success',
                'batal': 'bg-danger'
            }[status];
            
            invoiceStatus.className = `badge ${badgeClass}`;
            invoiceStatus.textContent = statusText;
        });
        
        // Initialize with default values if any
        if (userSelect.value) {
            userSelect.dispatchEvent(new Event('change'));
        }
        
        if (serviceSelect.value) {
            serviceSelect.dispatchEvent(new Event('change'));
        }
        
        // Form validation
        document.getElementById('transaksiForm').addEventListener('submit', function(e) {
            const user = userSelect.value;
            const service = serviceSelect.value;
            const total = totalHargaInput.value;
            
            if (!user || !service) {
                e.preventDefault();
                alert('Harap pilih customer dan layanan terlebih dahulu');
                return false;
            }
            
            if (parseInt(total) < 0) {
                e.preventDefault();
                alert('Total harga tidak boleh negatif');
                return false;
            }
            
            return true;
        });
    });
</script>
@endsection

@section('styles')
<style>
    .form-control[readonly] {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
    
    #customerInfo,
    #serviceInfo {
        min-height: 80px;
        display: flex;
        align-items: center;
    }
    
    .table-sm td {
        padding: 0.25rem;
        border: none;
    }
    
    .table-sm tr:not(:last-child) {
        border-bottom: 1px solid #dee2e6;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
    }
    
    .card-header.bg-light {
        background-color: #f8f9fa !important;
    }
</style>
@endsection