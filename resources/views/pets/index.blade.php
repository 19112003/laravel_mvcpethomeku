@extends('layout.app')

@section('title', 'Hewan Peliharaan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-dog me-2"></i>Hewan Peliharaan
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('pets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Hewan
        </a>
    </div>
</div>

<!-- Filter dan Search -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pets.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Cari Nama Hewan</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Cari...">
                    </div>
                    <div class="col-md-3">
                        <label for="jenis" class="form-label">Jenis Hewan</label>
                        <select class="form-select" id="jenis" name="jenis">
                            <option value="">Semua Jenis</option>
                            <option value="Anjing" {{ request('jenis') == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                            <option value="Kucing" {{ request('jenis') == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                            <option value="Burung" {{ request('jenis') == 'Burung' ? 'selected' : '' }}>Burung</option>
                            <option value="Kelinci" {{ request('jenis') == 'Kelinci' ? 'selected' : '' }}>Kelinci</option>
                            <option value="Hamster" {{ request('jenis') == 'Hamster' ? 'selected' : '' }}>Hamster</option>
                            <option value="Lainnya" {{ request('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="user_id" class="form-label">Pemilik</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">Semua Pemilik</option>
                            @foreach(\App\Models\User::where('role', 'customer')->get() as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <a href="{{ route('pets.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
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
                            Total Hewan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pets->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-paw fa-2x text-gray-300"></i>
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
                            Anjing</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $pets->where('jenis', 'Anjing')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dog fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Kucing</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $pets->where('jenis', 'Kucing')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-cat fa-2x text-gray-300"></i>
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
                            Hewan Lainnya</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $pets->whereNotIn('jenis', ['Anjing', 'Kucing'])->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-kiwi-bird fa-2x text-gray-300"></i>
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
            <i class="fas fa-list me-2"></i>Daftar Hewan Peliharaan
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Hewan</th>
                        <th>Jenis</th>
                        <th>Ras</th>
                        <th>Umur</th>
                        <th>Pemilik</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pets as $pet)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $pet->nama_pet }}</strong>
                        </td>
                        <td>
                            <span class="badge 
                                @if($pet->jenis == 'Anjing') bg-primary
                                @elseif($pet->jenis == 'Kucing') bg-info
                                @elseif($pet->jenis == 'Burung') bg-success
                                @elseif($pet->jenis == 'Kelinci') bg-warning
                                @else bg-secondary @endif">
                                {{ $pet->jenis }}
                            </span>
                        </td>
                        <td>{{ $pet->ras ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-dark">
                                {{ $pet->umur }} tahun
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('users.show', $pet->user_id) }}" class="text-decoration-none">
                                <i class="fas fa-user me-1"></i>{{ $pet->user->name }}
                            </a>
                        </td>
                        <td>{{ $pet->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('pets.show', $pet->id) }}" 
                                   class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pets.edit', $pet->id) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pets.destroy', $pet->id) }}" 
                                      method="POST" class="d-inline delete-form">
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
                                <i class="fas fa-paw fa-3x mb-3"></i>
                                <h5>Tidak ada data hewan peliharaan</h5>
                                <p>Tambahkan hewan peliharaan pertama Anda</p>
                                <a href="{{ route('pets.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Tambah Hewan
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($pets->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Menampilkan {{ $pets->firstItem() }} sampai {{ $pets->lastItem() }} dari {{ $pets->total() }} data
            </div>
            <nav aria-label="Page navigation">
                {{ $pets->links() }}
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
        document.getElementById('jenis').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('user_id').addEventListener('change', function() {
            this.form.submit();
        });
        
        // Search with debounce
        let searchTimeout;
        document.getElementById('search').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.form.submit();
            }, 500);
        });
    });
</script>
@endsection