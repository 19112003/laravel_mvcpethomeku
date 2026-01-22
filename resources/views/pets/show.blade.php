@extends('layout.app')

@section('title', 'Detail Hewan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-eye me-2"></i>Detail Hewan Peliharaan
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('pets.edit', $pet->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                    <i class="fas fa-trash me-1"></i>Hapus
                </button>
            </form>
        </div>
        <a href="{{ route('pets.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <!-- Informasi Hewan -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informasi Hewan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <div class="pet-avatar" style="
                            width: 150px;
                            height: 150px;
                            background: linear-gradient(135deg, 
                                @if($pet->jenis == 'Anjing') #4e73df
                                @elseif($pet->jenis == 'Kucing') #36b9cc
                                @elseif($pet->jenis == 'Burung') #1cc88a
                                @elseif($pet->jenis == 'Kelinci') #f6c23e
                                @else #6c757d @endif, 
                                @if($pet->jenis == 'Anjing') #3a56c7
                                @elseif($pet->jenis == 'Kucing') #2c9faf
                                @elseif($pet->jenis == 'Burung') #17a673
                                @elseif($pet->jenis == 'Kelinci') #dda20a
                                @else #545b62 @endif);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            color: white;
                            font-size: 4rem;
                            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                        ">
                            @if($pet->jenis == 'Anjing')
                                <i class="fas fa-dog"></i>
                            @elseif($pet->jenis == 'Kucing')
                                <i class="fas fa-cat"></i>
                            @elseif($pet->jenis == 'Burung')
                                <i class="fas fa-dove"></i>
                            @elseif($pet->jenis == 'Kelinci')
                                <i class="fas fa-paw"></i>
                            @else
                                <i class="fas fa-paw"></i>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Nama Hewan</th>
                                <td>
                                    <strong class="fs-5">{{ $pet->nama_pet }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Jenis</th>
                                <td>
                                    <span class="badge 
                                        @if($pet->jenis == 'Anjing') bg-primary
                                        @elseif($pet->jenis == 'Kucing') bg-info
                                        @elseif($pet->jenis == 'Burung') bg-success
                                        @elseif($pet->jenis == 'Kelinci') bg-warning
                                        @else bg-secondary @endif fs-6">
                                        {{ $pet->jenis }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Ras/Breed</th>
                                <td>{{ $pet->ras ?? '<span class="text-muted">-</span>' }}</td>
                            </tr>
                            <tr>
                                <th>Umur</th>
                                <td>
                                    <span class="badge bg-light text-dark fs-6">
                                        {{ $pet->umur }} tahun
                                        @if($pet->umur < 1)
                                            ({{ round($pet->umur * 12) }} bulan)
                                        @endif
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>ID Hewan</th>
                                <td><code>PET-{{ str_pad($pet->id, 6, '0', STR_PAD_LEFT) }}</code></td>
                            </tr>
                            <tr>
                                <th>Tanggal Pendaftaran</th>
                                <td>
                                    {{ $pet->created_at->translatedFormat('l, d F Y') }}
                                    <small class="text-muted">
                                        ({{ $pet->created_at->diffForHumans() }})
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <th>Terakhir Diupdate</th>
                                <td>
                                    {{ $pet->updated_at->translatedFormat('l, d F Y H:i') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Informasi Pemilik -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>Informasi Pemilik
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="user-avatar" style="
                        width: 80px;
                        height: 80px;
                        background: linear-gradient(135deg, var(--primary-color), #3a56c7);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto;
                        color: white;
                        font-size: 2rem;
                        font-weight: bold;
                    ">
                        {{ strtoupper(substr($pet->user->name, 0, 1)) }}
                    </div>
                </div>
                <h5>{{ $pet->user->name }}</h5>
                <p class="text-muted mb-2">
                    <i class="fas fa-envelope me-1"></i>{{ $pet->user->email }}
                </p>
                <span class="badge bg-primary">{{ ucfirst($pet->user->role) }}</span>
                <hr>
                <a href="{{ route('users.show', $pet->user_id) }}" 
                   class="btn btn-outline-primary btn-sm w-100">
                    <i class="fas fa-external-link-alt me-1"></i>Lihat Profil Pemilik
                </a>
            </div>
        </div>
        
        <!-- Statistik -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Statistik
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Total Hewan Milik Pemilik:</span>
                        <strong>
                            {{ \App\Models\Pet::where('user_id', $pet->user_id)->count() }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Hewan dengan Jenis Sama:</span>
                        <strong>
                            {{ \App\Models\Pet::where('jenis', $pet->jenis)->count() }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Rata-rata Umur Hewan:</span>
                        <strong>
                            {{ number_format(\App\Models\Pet::avg('umur'), 1) }} tahun
                        </strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="#" class="btn btn-outline-primary w-100">
                            <i class="fas fa-calendar-plus me-1"></i>Jadwalkan Perawatan
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="#" class="btn btn-outline-success w-100">
                            <i class="fas fa-syringe me-1"></i>Catatan Vaksin
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="#" class="btn btn-outline-info w-100">
                            <i class="fas fa-file-medical me-1"></i>Riwayat Medis
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="#" class="btn btn-outline-warning w-100">
                            <i class="fas fa-camera me-1"></i>Tambah Foto
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .pet-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 4rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .user-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color), #3a56c7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 2rem;
        font-weight: bold;
        box-shadow: 0 3px 10px rgba(78, 115, 223, 0.3);
    }
    
    .table th {
        background-color: #f8f9fa;
    }
</style>
@endsection