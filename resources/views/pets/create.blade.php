@extends('layout.app')

@section('title', 'Tambah Hewan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-plus me-2"></i>Tambah Hewan Peliharaan
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('pets.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-paw me-2"></i>Form Tambah Hewan
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pets.store') }}" method="POST">
                    @csrf
                    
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
                                            {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Hanya menampilkan pengguna dengan role customer
                            </small>
                        </div>
                        
                        <!-- Nama Hewan -->
                        <div class="col-md-6 mb-3">
                            <label for="nama_pet" class="form-label">
                                <i class="fas fa-dog me-1"></i>Nama Hewan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama_pet') is-invalid @enderror" 
                                   id="nama_pet" name="nama_pet" value="{{ old('nama_pet') }}" 
                                   placeholder="Contoh: Rocky, Kitty, dll" required>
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
                                <option value="Anjing" {{ old('jenis') == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                                <option value="Kucing" {{ old('jenis') == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                                <option value="Burung" {{ old('jenis') == 'Burung' ? 'selected' : '' }}>Burung</option>
                                <option value="Kelinci" {{ old('jenis') == 'Kelinci' ? 'selected' : '' }}>Kelinci</option>
                                <option value="Hamster" {{ old('jenis') == 'Hamster' ? 'selected' : '' }}>Hamster</option>
                                <option value="Ikan" {{ old('jenis') == 'Ikan' ? 'selected' : '' }}>Ikan</option>
                                <option value="Ular" {{ old('jenis') == 'Ular' ? 'selected' : '' }}>Ular</option>
                                <option value="Kura-kura" {{ old('jenis') == 'Kura-kura' ? 'selected' : '' }}>Kura-kura</option>
                                <option value="Lainnya" {{ old('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                                   id="ras" name="ras" value="{{ old('ras') }}" 
                                   placeholder="Contoh: Persian, Golden Retriever, dll">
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
                                       id="umur" name="umur" value="{{ old('umur') }}" 
                                       min="0" max="50" step="0.5" placeholder="0">
                                <span class="input-group-text">tahun</span>
                                @error('umur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                Gunakan titik (.) untuk desimal. Contoh: 1.5 untuk 1 tahun 6 bulan
                            </small>
                        </div>
                        
                        <!-- Catatan -->
                        <div class="col-md-6 mb-3">
                            <label for="catatan" class="form-label">
                                <i class="fas fa-sticky-note me-1"></i>Catatan Tambahan
                            </label>
                            <textarea class="form-control" id="catatan" name="catatan" 
                                      rows="1" placeholder="Catatan khusus (alergi, penyakit, dll)">
                                {{ old('catatan') }}
                            </textarea>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-redo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Simpan Hewan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Petunjuk -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Petunjuk Pengisian
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Pastikan pemilik sudah terdaftar sebagai customer</li>
                    <li>Isi nama hewan dengan jelas untuk memudahkan identifikasi</li>
                    <li>Jika jenis hewan tidak ada dalam pilihan, pilih "Lainnya"</li>
                    <li>Ras bisa dikosongkan jika tidak diketahui</li>
                    <li>Umur bisa dalam bentuk desimal untuk bulan (0.5 = 6 bulan)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection