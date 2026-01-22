@extends('layout.app')

@section('title', 'Edit Layanan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-edit me-2"></i>Edit Layanan
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('services.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <a href="{{ route('services.show', $service->id) }}" class="btn btn-info">
            <i class="fas fa-eye me-1"></i>Detail
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-concierge-bell me-2"></i>Edit Data Layanan
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                        </h6>
                    </div>
                    
                    <!-- Nama Layanan -->
                    <div class="mb-3">
                        <label for="nama_service" class="form-label">
                            <i class="fas fa-tag me-1"></i>Nama Layanan
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('nama_service') is-invalid @enderror" 
                               id="nama_service" name="nama_service" 
                               value="{{ old('nama_service', $service->nama_service) }}" required>
                        @error('nama_service')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Harga -->
                    <div class="mb-3">
                        <label for="harga" class="form-label">
                            <i class="fas fa-money-bill-wave me-1"></i>Harga
                            <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                   id="harga" name="harga" 
                                   value="{{ old('harga', $service->harga) }}" 
                                   min="0" step="1000" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            <i class="fas fa-align-left me-1"></i>Deskripsi Layanan
                        </label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $service->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Karakter: <span id="charCount">{{ strlen($service->deskripsi ?? '') }}</span>/500
                            </small>
                        </div>
                    </div>
                    
                    <!-- Perbandingan Harga -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-line me-2"></i>Analisis Harga
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Harga Sebelumnya</label>
                                        <div class="form-control bg-light">
                                            <strong class="text-muted">
                                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Harga Baru</label>
                                        <div class="form-control bg-light">
                                            <strong id="newPricePreview" class="text-success">
                                                Rp {{ number_format(old('harga', $service->harga), 0, ',', '.') }}
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                @php
                                    $oldPrice = $service->harga;
                                    $newPrice = old('harga', $service->harga);
                                    $difference = $newPrice - $oldPrice;
                                    $percentage = $oldPrice > 0 ? round(($difference / $oldPrice) * 100, 1) : 0;
                                @endphp
                                <div class="badge 
                                    @if($difference > 0) bg-success
                                    @elseif($difference < 0) bg-danger
                                    @else bg-secondary @endif fs-6">
                                    @if($difference > 0)
                                        <i class="fas fa-arrow-up me-1"></i>Naik
                                    @elseif($difference < 0)
                                        <i class="fas fa-arrow-down me-1"></i>Turun
                                    @else
                                        <i class="fas fa-equals me-1"></i>Sama
                                    @endif
                                    {{ abs($percentage) }}% (Rp {{ number_format(abs($difference), 0, ',', '.') }})
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Preview Perubahan -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-history me-2"></i>Preview Perubahan
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Data Lama:</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Nama:</strong> {{ $service->nama_service }}</li>
                                        <li><strong>Harga:</strong> Rp {{ number_format($service->harga, 0, ',', '.') }}</li>
                                        <li><strong>Deskripsi:</strong> {{ Str::limit($service->deskripsi, 50) }}</li>
                                        <li><strong>Update Terakhir:</strong> {{ $service->updated_at->format('d/m/Y H:i') }}</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Data Baru:</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Nama:</strong> <span id="preview-nama">{{ old('nama_service', $service->nama_service) }}</span></li>
                                        <li><strong>Harga:</strong> <span id="preview-harga">Rp {{ number_format(old('harga', $service->harga), 0, ',', '.') }}</span></li>
                                        <li><strong>Deskripsi:</strong> <span id="preview-deskripsi">{{ Str::limit(old('deskripsi', $service->deskripsi), 50) }}</span></li>
                                        <li><strong>Update:</strong> <span id="preview-update">{{ now()->format('d/m/Y H:i') }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Sistem -->
                    <div class="mb-4">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Informasi Sistem:</strong> 
                            Layanan ini dibuat pada {{ $service->created_at->format('d/m/Y H:i') }} 
                            dan terakhir diupdate {{ $service->updated_at->diffForHumans() }}.
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-secondary me-md-2" 
                                        onclick="resetForm()">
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
        
        <!-- Danger Zone -->
        <div class="card border-danger mt-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Zona Berbahaya
                </h5>
            </div>
            <div class="card-body">
                <p class="text-danger mb-3">
                    <i class="fas fa-info-circle me-1"></i>
                    Tindakan ini akan menghapus layanan secara permanen. 
                    Jika layanan ini pernah digunakan dalam transaksi, data transaksi tetap tersimpan.
                </p>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Peringatan:</strong> {{ \App\Models\Transaksi::where('service_id', $service->id)->count() }} 
                        transaksi menggunakan layanan ini.
                    </div>
                    <form action="{{ route('services.destroy', $service->id) }}" method="POST" 
                          onsubmit="return confirmDelete()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Hapus Layanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete() {
        const serviceName = "{{ $service->nama_service }}";
        const transactionCount = {{ \App\Models\Transaksi::where('service_id', $service->id)->count() }};
        
        let message = `Apakah Anda yakin ingin menghapus layanan "${serviceName}"?`;
        
        if (transactionCount > 0) {
            message += `\n\nPeringatan: Ada ${transactionCount} transaksi yang menggunakan layanan ini.`;
            message += `\nData transaksi akan tetap tersimpan, tetapi layanan akan dihapus dari sistem.`;
        }
        
        message += `\n\nTindakan ini tidak dapat dibatalkan!`;
        
        return confirm(message);
    }
    
    function resetForm() {
        if (confirm('Apakah Anda yakin ingin mengembalikan semua perubahan?')) {
            document.getElementById('nama_service').value = "{{ $service->nama_service }}";
            document.getElementById('harga').value = {{ $service->harga }};
            document.getElementById('deskripsi').value = `{{ $service->deskripsi }}`;
            updatePreviews();
        }
    }
    
    function updatePreviews() {
        const nama = document.getElementById('nama_service').value;
        const harga = parseInt(document.getElementById('harga').value) || 0;
        const deskripsi = document.getElementById('deskripsi').value;
        
        // Update previews
        document.getElementById('preview-nama').textContent = nama || '-';
        document.getElementById('preview-harga').textContent = 'Rp ' + harga.toLocaleString('id-ID');
        document.getElementById('preview-deskripsi').textContent = deskripsi ? deskripsi.substring(0, 50) + (deskripsi.length > 50 ? '...' : '') : '-';
        document.getElementById('newPricePreview').textContent = 'Rp ' + harga.toLocaleString('id-ID');
        
        // Update character count
        document.getElementById('charCount').textContent = deskripsi.length;
        
        if (deskripsi.length > 500) {
            document.getElementById('charCount').style.color = 'red';
        } else {
            document.getElementById('charCount').style.color = '';
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = ['nama_service', 'harga', 'deskripsi'];
        
        inputs.forEach(inputId => {
            const input = document.getElementById(inputId);
            if (input) {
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
    .card.border-danger {
        border-width: 2px;
    }
    
    #preview-nama,
    #preview-harga,
    #preview-deskripsi {
        color: var(--primary-color);
        font-weight: 500;
    }
    
    .form-control[readonly] {
        background-color: #f8f9fa;
    }
    
    .alert-info {
        background-color: #d1ecf1;
        border-color: #bee5eb;
        color: #0c5460;
    }
</style>
@endsection