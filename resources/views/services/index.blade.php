@extends('layout.app')

@section('title', 'Layanan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-concierge-bell me-2"></i>Layanan
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('services.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Layanan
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
                            Total Layanan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $services->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-concierge-bell fa-2x text-gray-300"></i>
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
                            Harga Tertinggi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp {{ number_format($services->max('harga') ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-arrow-up fa-2x text-gray-300"></i>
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
                            Harga Terendah</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp {{ number_format($services->min('harga') ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-arrow-down fa-2x text-gray-300"></i>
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
                            Rata-rata Harga</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp {{ number_format($services->avg('harga') ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calculator fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search dan Filter -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="searchInput" 
                                   placeholder="Cari layanan berdasarkan nama atau deskripsi...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-grid gap-2 d-md-flex">
                            <button class="btn btn-outline-primary me-2" id="sortAsc">
                                <i class="fas fa-sort-amount-up me-1"></i>Termurah
                            </button>
                            <button class="btn btn-outline-primary" id="sortDesc">
                                <i class="fas fa-sort-amount-down me-1"></i>Termahal
                            </button>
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
            <i class="fas fa-list me-2"></i>Daftar Layanan
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="servicesTable">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="25%">Nama Layanan</th>
                        <th width="20%">Harga</th>
                        <th width="35%">Deskripsi</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr class="service-row" data-price="{{ $service->harga }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $service->nama_service }}</strong>
                            <div class="small text-muted">
                                ID: SERV-{{ str_pad($service->id, 6, '0', STR_PAD_LEFT) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-success fs-6">
                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                            </span>
                            <div class="small text-muted">
                                {{ $service->created_at->diffForHumans() }}
                            </div>
                        </td>
                        <td>
                            @if($service->deskripsi)
                                <div class="service-description">
                                    {{ Str::limit($service->deskripsi, 100) }}
                                    @if(strlen($service->deskripsi) > 100)
                                        <a href="#" class="text-primary read-more" 
                                           data-description="{{ $service->deskripsi }}">
                                            Selengkapnya
                                        </a>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted">Tidak ada deskripsi</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('services.show', $service->id) }}" 
                                   class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('services.edit', $service->id) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('services.destroy', $service->id) }}" 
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
                        <td colspan="5" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-concierge-bell fa-3x mb-3"></i>
                                <h5>Tidak ada data layanan</h5>
                                <p>Tambahkan layanan pertama Anda</p>
                                <a href="{{ route('services.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Tambah Layanan
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-end"><strong>Total:</strong></td>
                        <td colspan="3">
                            <strong>Rp {{ number_format($services->sum('harga'), 0, ',', '.') }}</strong>
                            <small class="text-muted ms-2">
                                (Total semua layanan)
                            </small>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Modal untuk deskripsi lengkap -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Deskripsi Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="fullDescription">
                <!-- Deskripsi akan dimuat di sini -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const serviceRows = document.querySelectorAll('.service-row');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            serviceRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
        
        // Sort by price
        let ascending = true;
        
        document.getElementById('sortAsc').addEventListener('click', function() {
            sortTable(true);
        });
        
        document.getElementById('sortDesc').addEventListener('click', function() {
            sortTable(false);
        });
        
        function sortTable(ascending) {
            const tbody = document.querySelector('#servicesTable tbody');
            const rows = Array.from(tbody.querySelectorAll('.service-row'));
            
            rows.sort((a, b) => {
                const priceA = parseInt(a.getAttribute('data-price'));
                const priceB = parseInt(b.getAttribute('data-price'));
                
                return ascending ? priceA - priceB : priceB - priceA;
            });
            
            // Clear and reappend sorted rows
            rows.forEach(row => tbody.appendChild(row));
            
            // Update row numbers
            tbody.querySelectorAll('.service-row').forEach((row, index) => {
                row.querySelector('td:first-child').textContent = index + 1;
            });
        }
        
        // Modal untuk deskripsi lengkap
        const readMoreLinks = document.querySelectorAll('.read-more');
        const fullDescription = document.getElementById('fullDescription');
        const descriptionModal = new bootstrap.Modal(document.getElementById('descriptionModal'));
        
        readMoreLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                fullDescription.textContent = this.getAttribute('data-description');
                descriptionModal.show();
            });
        });
        
        // Export functionality
        document.getElementById('exportBtn')?.addEventListener('click', function() {
            alert('Fitur ekspor akan tersedia dalam versi berikutnya!');
        });
    });
</script>
@endsection

@section('styles')
<style>
    .service-description {
        line-height: 1.5;
        color: #666;
    }
    
    .read-more {
        cursor: pointer;
        text-decoration: none;
        font-size: 0.9em;
    }
    
    .read-more:hover {
        text-decoration: underline;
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