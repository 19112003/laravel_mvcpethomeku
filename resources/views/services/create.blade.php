@extends('layout.app')

@section('title', 'Tambah Layanan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-plus me-2"></i>Tambah Layanan Baru
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('services.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-concierge-bell me-2"></i>Form Tambah Layanan
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    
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
                               value="{{ old('nama_service') }}" 
                               placeholder="Contoh: Grooming, Vaksinasi, Penitipan, dll" required>
                        @error('nama_service')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Berikan nama yang jelas dan mudah dipahami
                        </small>
                    </div>
                    
                    <div class="row">
                        <!-- Harga -->
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">
                                <i class="fas fa-money-bill-wave me-1"></i>Harga
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                       id="harga" name="harga" value="{{ old('harga') }}" 
                                       min="0" step="1000" placeholder="0" required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                Masukkan harga dalam rupiah tanpa titik atau koma
                            </small>
                        </div>
                        
                        <!-- Kategori -->
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">
                                <i class="fas fa-layer-group me-1"></i>Kategori (Opsional)
                            </label>
                            <select class="form-select" id="kategori" name="kategori">
                                <option value="">Pilih Kategori...</option>
                                <option value="Grooming" {{ old('kategori') == 'Grooming' ? 'selected' : '' }}>Grooming</option>
                                <option value="Kesehatan" {{ old('kategori') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="Penitipan" {{ old('kategori') == 'Penitipan' ? 'selected' : '' }}>Penitipan</option>
                                <option value="Pelatihan" {{ old('kategori') == 'Pelatihan' ? 'selected' : '' }}>Pelatihan</option>
                                <option value="Transportasi" {{ old('kategori') == 'Transportasi' ? 'selected' : '' }}>Transportasi</option>
                                <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            <small class="form-text text-muted">
                                Kategorikan layanan untuk memudahkan pencarian
                            </small>
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            <i class="fas fa-align-left me-1"></i>Deskripsi Layanan
                        </label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" 
                                  placeholder="Jelaskan detail layanan, manfaat, durasi, dan informasi penting lainnya...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Karakter: <span id="charCount">0</span>/500
                            </small>
                        </div>
                    </div>
                    
                    <!-- Durasi dan Fitur -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="durasi" class="form-label">
                                <i class="fas fa-clock me-1"></i>Durasi (Opsional)
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="durasi" name="durasi" 
                                       value="{{ old('durasi') }}" min="1" placeholder="60">
                                <select class="form-select" name="durasi_satuan" style="max-width: 120px;">
                                    <option value="menit">Menit</option>
                                    <option value="jam">Jam</option>
                                    <option value="hari">Hari</option>
                                </select>
                            </div>
                            <small class="form-text text-muted">
                                Perkiraan waktu penyelesaian layanan
                            </small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-check-circle me-1"></i>Fitur Unggulan
                            </label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="populer" name="populer">
                                <label class="form-check-label" for="populer">
                                    Tandai sebagai Layanan Populer
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="tersedia" name="tersedia" checked>
                                <label class="form-check-label" for="tersedia">
                                    Tersedia untuk Booking
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Preview -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-eye me-2"></i>Preview Layanan
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 id="preview-nama" class="text-primary">Nama Layanan</h5>
                                    <p id="preview-deskripsi" class="text-muted mb-2">Deskripsi layanan akan muncul di sini...</p>
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-secondary" id="preview-kategori">Kategori</span>
                                        <span class="badge bg-info" id="preview-durasi">Durasi</span>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <h4 class="text-success" id="preview-harga">Rp 0</h4>
                                    <small class="text-muted">Harga</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-redo me-1"></i>Reset Form
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Simpan Layanan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Panduan -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i>Tips Menambah Layanan
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Gunakan nama yang deskriptif dan mudah dipahami pelanggan</li>
                    <li>Sertakan deskripsi lengkap termasuk manfaat dan prosedur</li>
                    <li>Tentukan harga yang kompetitif dan sesuai dengan kualitas layanan</li>
                    <li>Jika ada durasi layanan, sertakan untuk mengatur ekspektasi pelanggan</li>
                    <li>Kategorikan layanan untuk memudahkan pencarian</li>
                    <li>Centang "Layanan Populer" untuk layanan yang paling diminati</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const previewNama = document.getElementById('preview-nama');
        const previewHarga = document.getElementById('preview-harga');
        const previewDeskripsi = document.getElementById('preview-deskripsi');
        const previewKategori = document.getElementById('preview-kategori');
        const previewDurasi = document.getElementById('preview-durasi');
        const charCount = document.getElementById('charCount');
        const deskripsiInput = document.getElementById('deskripsi');
        
        // Live preview untuk nama layanan
        document.getElementById('nama_service').addEventListener('input', function() {
            previewNama.textContent = this.value || 'Nama Layanan';
        });
        
        // Live preview untuk harga
        function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    document.getElementById('harga').addEventListener('input', function () {
        const harga = parseInt(this.value.replace(/\D/g, '')) || 0;
        document.getElementById('preview-harga').textContent = formatRupiah(harga);
    });
        
        // Live preview untuk deskripsi
        deskripsiInput.addEventListener('input', function() {
            previewDeskripsi.textContent = this.value || 'Deskripsi layanan akan muncul di sini...';
            
            // Character counter
            const count = this.value.length;
            charCount.textContent = count;
            
            if (count > 500) {
                charCount.style.color = 'red';
            } else {
                charCount.style.color = '';
            }
        });
        
        // Live preview untuk kategori
        document.getElementById('kategori').addEventListener('change', function() {
            previewKategori.textContent = this.value || 'Kategori';
            previewKategori.style.display = this.value ? 'inline-block' : 'none';
        });
        
        // Live preview untuk durasi
        const durasiInput = document.getElementById('durasi');
        const durasiSatuan = document.querySelector('select[name="durasi_satuan"]');
        
        function updateDurasiPreview() {
            const durasi = durasiInput.value;
            const satuan = durasiSatuan.value;
            
            if (durasi) {
                previewDurasi.textContent = durasi + ' ' + satuan;
                previewDurasi.style.display = 'inline-block';
            } else {
                previewDurasi.style.display = 'none';
            }
        }
        
        durasiInput.addEventListener('input', updateDurasiPreview);
        durasiSatuan.addEventListener('change', updateDurasiPreview);
        
        // Format harga saat submit
        form.addEventListener('submit', function() {
            const hargaInput = document.getElementById('harga');
            const harga = parseInt(hargaInput.value);
            
            if (harga < 0) {
                hargaInput.value = 0;
            }
        });
        
        // Initialize previews
        updateDurasiPreview();
    });
</script>
@endsection

@section('styles')
<style>
    #preview-nama {
        transition: color 0.3s;
    }
    
    #preview-harga {
        transition: all 0.3s;
    }
    
    #preview-deskripsi {
        min-height: 24px;
        transition: all 0.3s;
    }
    
    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    textarea {
        resize: vertical;
        min-height: 100px;
    }
</style>
@endsection