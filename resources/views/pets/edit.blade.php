@extends('layout.app')

@section('title', 'Edit Hewan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-edit me-2"></i>Edit Hewan Peliharaan
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('pets.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <a href="{{ route('pets.show', $pet->id) }}" class="btn btn-info">
            <i class="fas fa-eye me-1"></i>Detail
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-paw me-2"></i>Edit Data Hewan
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pets.update', $pet->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Pemilik -->
                        <div class="col-md-6 mb-3">
                            <label for="user_id" class="form-label">
                                <i class="fas fa-user me-1"></i>Pemilik
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('user_id') is-invalid @enderror" 
                                    id="user_id" name="user_id" required>
                                <option value="">Pilih Pemilik...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ old('user_id', $pet->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Nama Hewan -->
                        <div class="col-md-6 mb-3">
                            <label for="nama_pet" class="form-label">
                                <i class="fas fa-dog me-1"></i>Nama Hewan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama_pet') is-invalid @enderror" 
                                   id="nama_pet" name="nama_pet" 
                                   value="{{ old('nama_pet', $pet->nama_pet) }}" required>
                            @error('nama_pet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Jenis Hewan -->
                        <div class="col-md-6 mb-3">
                            <label for="jenis" class="form-label">
                                <i class="fas fa-kiwi-bird me-1"></i>Jenis Hewan
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('jenis') is-invalid @enderror" 
                                    id="jenis" name="jenis" required>
                                <option value="">Pilih Jenis...</option>
                                <option value="Anjing" {{ old('jenis', $pet->jenis) == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                                <option value="Kucing" {{ old('jenis', $pet->jenis) == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                                <option value="Burung" {{ old('jenis', $pet->jenis) == 'Burung' ? 'selected' : '' }}>Burung</option>
                                <option value="Kelinci" {{ old('jenis', $pet->jenis) == 'Kelinci' ? 'selected' : '' }}>Kelinci</option>
                                <option value="Hamster" {{ old('jenis', $pet->jenis) == 'Hamster' ? 'selected' : '' }}>Hamster</option>
                                <option value="Ikan" {{ old('jenis', $pet->jenis) == 'Ikan' ? 'selected' : '' }}>Ikan</option>
                                <option value="Ular" {{ old('jenis', $pet->jenis) == 'Ular' ? 'selected' : '' }}>Ular</option>
                                <option value="Kura-kura" {{ old('jenis', $pet->jenis) == 'Kura-kura' ? 'selected' : '' }}>Kura-kura</option>
                                <option value="Lainnya" {{ old('jenis', $pet->jenis) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Ras -->
                        <div class="col-md-6 mb-3">
                            <label for="ras" class="form-label">
                                <i class="fas fa-dna me-1"></i>Ras/Breed
                            </label>
                            <input type="text" class="form-control @error('ras') is-invalid @enderror" 
                                   id="ras" name="ras" value="{{ old('ras', $pet->ras) }}">
                            @error('ras')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Umur -->
                        <div class="col-md-6 mb-3">
                            <label for="umur" class="form-label">
                                <i class="fas fa-birthday-cake me-1"></i>Umur (tahun)
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('umur') is-invalid @enderror" 
                                       id="umur" name="umur" 
                                       value="{{ old('umur', $pet->umur) }}" 
                                       min="0" max="50" step="0.5" required>
                                <span class="input-group-text">tahun</span>
                                @error('umur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                {{ $pet->umur }} tahun = {{ round($pet->umur * 12) }} bulan
                            </small>
                        </div>
                        
                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-info-circle me-1"></i>Informasi Sistem
                            </label>
                            <div class="form-control bg-light">
                                <div class="d-flex justify-content-between">
                                    <small>Dibuat:</small>
                                    <small>{{ $pet->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small>Diupdate:</small>
                                    <small>{{ $pet->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Preview Perubahan -->
                    <div class="card mb-3">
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
                                        <li><strong>Nama:</strong> {{ $pet->nama_pet }}</li>
                                        <li><strong>Jenis:</strong> {{ $pet->jenis }}</li>
                                        <li><strong>Ras:</strong> {{ $pet->ras ?? '-' }}</li>
                                        <li><strong>Umur:</strong> {{ $pet->umur }} tahun</li>
                                        <li><strong>Pemilik:</strong> {{ $pet->user->name }}</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Data Baru:</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Nama:</strong> <span id="preview-nama">{{ old('nama_pet', $pet->nama_pet) }}</span></li>
                                        <li><strong>Jenis:</strong> <span id="preview-jenis">{{ old('jenis', $pet->jenis) }}</span></li>
                                        <li><strong>Ras:</strong> <span id="preview-ras">{{ old('ras', $pet->ras) ?: '-' }}</span></li>
                                        <li><strong>Umur:</strong> <span id="preview-umur">{{ old('umur', $pet->umur) }}</span> tahun</li>
                                        <li><strong>Pemilik:</strong> <span id="preview-pemilik">{{ $pet->user->name }}</span></li>
                                    </ul>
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
                    Tindakan ini akan menghapus hewan secara permanen. Data tidak dapat dikembalikan.
                </p>
                <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" 
                      onsubmit="return confirmDelete()">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Hapus Hewan Ini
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
        return confirm('Apakah Anda yakin ingin menghapus hewan "{{ $pet->nama_pet }}"? Tindakan ini tidak dapat dibatalkan!');
    }
    
    // Live preview
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = ['nama_pet', 'jenis', 'ras', 'umur'];
        
        inputs.forEach(inputId => {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(`preview-${inputId}`);
            
            if (input && preview) {
                input.addEventListener('input', function() {
                    preview.textContent = this.value || (inputId === 'ras' ? '-' : '');
                    
                    if (inputId === 'pemilik') {
                        const selectedOption = input.options[input.selectedIndex];
                        preview.textContent = selectedOption ? selectedOption.text.split('(')[0].trim() : '';
                    }
                });
            }
        });
        
        // Update pemilik preview
        const userSelect = document.getElementById('user_id');
        const pemilikPreview = document.getElementById('preview-pemilik');
        
        if (userSelect && pemilikPreview) {
            userSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption && selectedOption.value) {
                    pemilikPreview.textContent = selectedOption.text.split('(')[0].trim();
                }
            });
        }
    });
</script>
@endsection

@section('styles')
<style>
    .card.border-danger {
        border-width: 2px;
    }
    
    #preview-nama,
    #preview-jenis,
    #preview-ras,
    #preview-umur,
    #preview-pemilik {
        font-weight: 500;
        color: var(--primary-color);
    }
</style>
@endsection