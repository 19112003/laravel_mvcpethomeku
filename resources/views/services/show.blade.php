@extends('layout.app')

@section('title', 'Detail Layanan - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-eye me-2"></i>Detail Layanan
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('services.edit', $service->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                    <i class="fas fa-trash me-1"></i>Hapus
                </button>
            </form>
        </div>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <!-- Informasi Utama -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informasi Layanan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-4 mb-md-0">
                        <div class="service-icon" style="
                            width: 120px;
                            height: 120px;
                            background: linear-gradient(135deg, var(--primary-color), #3a56c7);
                            border-radius: 20px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            color: white;
                            font-size: 3.5rem;
                            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
                        ">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                    </div>
                    
                    <div class="col-md-9">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Layanan</th>
                                <td>
                                    <strong class="fs-5">{{ $service->nama_service }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>
                                    <span class="badge bg-success fs-6">
                                        Rp {{ number_format($service->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>ID Layanan</th>
                                <td>
                                    <code>SERV-{{ str_pad($service->id, 6, '0', STR_PAD_LEFT) }}</code>
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <td>
                                    {{ $service->created_at->translatedFormat('l, d F Y') }}
                                    <small class="text-muted">
                                        ({{ $service->created_at->diffForHumans() }})
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <th>Terakhir Diupdate</th>
                                <td>
                                    {{ $service->updated_at->translatedFormat('l, d F Y H:i') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Deskripsi -->
                <div class="mt-4">
                    <h6 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-align-left me-2"></i>Deskripsi Layanan
                    </h6>
                    @if($service->deskripsi)
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($service->deskripsi)) !!}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Tidak ada deskripsi untuk layanan ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Statistik Penggunaan -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Statistik Penggunaan
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <h3 class="text-primary mb-1">
                                {{ \App\Models\Transaksi::where('service_id', $service->id)->count() }}
                            </h3>
                            <p class="mb-0 text-muted">Total Transaksi</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <h3 class="text-success mb-1">
                                Rp {{ number_format(
                                    \App\Models\Transaksi::where('service_id', $service->id)->sum('total_harga'), 
                                    0, ',', '.'
                                ) }}
                            </h3>
                            <p class="mb-0 text-muted">Total Pendapatan</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-info bg-opacity-10 rounded">
                            <h3 class="text-info mb-1">
                                @php
                                    $transactions = \App\Models\Transaksi::where('service_id', $service->id)->get();
                                    $completed = $transactions->where('status', 'selesai')->count();
                                    $total = $transactions->count();
                                    $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;
                                @endphp
                                {{ $percentage }}%
                            </h3>
                            <p class="mb-0 text-muted">Rate Penyelesaian</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('transaksis.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-1"></i>Buat Transaksi Baru
                    </a>
                    <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#copyModal">
                        <i class="fas fa-copy me-1"></i>Duplikat Layanan
                    </a>
                    <button class="btn btn-outline-success" onclick="shareService()">
                        <i class="fas fa-share-alt me-1"></i>Bagikan
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Informasi Teknis -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-cogs me-2"></i>Informasi Teknis
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span class="badge bg-success">Aktif</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Karakter Deskripsi:</span>
                        <span>{{ strlen($service->deskripsi ?? '') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Rata-rata Harga Layanan:</span>
                        <span>Rp {{ number_format(\App\Models\Service::avg('harga'), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Layanan Serupa -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-link me-2"></i>Layanan Serupa
                </h5>
            </div>
            <div class="card-body">
                @php
                    $similarServices = \App\Models\Service::where('id', '!=', $service->id)
                        ->orderBy('harga', 'asc')
                        ->limit(3)
                        ->get();
                @endphp
                
                @forelse($similarServices as $similar)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $similar->nama_service }}</h6>
                                <small class="text-muted">{{ Str::limit($similar->deskripsi, 50) }}</small>
                            </div>
                            <span class="badge bg-success">
                                Rp {{ number_format($similar->harga, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('services.show', $similar->id) }}" class="small text-decoration-none">
                            Lihat detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                @empty
                    <p class="text-muted mb-0">Tidak ada layanan serupa</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Duplikat -->
<div class="modal fade" id="copyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Duplikat Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('services.duplicate', $service->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menduplikasi layanan "{{ $service->nama_service }}"?</p>
                    <div class="mb-3">
                        <label for="new_name" class="form-label">Nama Baru (Opsional)</label>
                        <input type="text" class="form-control" id="new_name" name="new_name" 
                               value="Salinan dari {{ $service->nama_service }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Duplikat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function shareService() {
        const serviceData = {
            name: "{{ $service->nama_service }}",
            price: "Rp {{ number_format($service->harga, 0, ',', '.') }}",
            description: "{{ Str::limit($service->deskripsi ?? '', 100) }}",
            url: window.location.href
        };
        
        if (navigator.share) {
            navigator.share({
                title: serviceData.name,
                text: `${serviceData.name} - ${serviceData.price}\n${serviceData.description}`,
                url: serviceData.url
            })
            .then(() => console.log('Berhasil dibagikan'))
            .catch(error => console.log('Gagal berbagi:', error));
        } else {
            // Fallback untuk browser yang tidak support Web Share API
            const text = `${serviceData.name}\nHarga: ${serviceData.price}\n\n${serviceData.description}\n\nLihat detail: ${serviceData.url}`;
            
            navigator.clipboard.writeText(text)
                .then(() => {
                    alert('Informasi layanan telah disalin ke clipboard!');
                })
                .catch(err => {
                    console.error('Gagal menyalin:', err);
                });
        }
    }
    
    // Print functionality
    document.getElementById('printBtn')?.addEventListener('click', function() {
        window.print();
    });
</script>
@endsection

@section('styles')
<style>
    .service-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, var(--primary-color), #3a56c7);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 3.5rem;
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
    }
    
    .table th {
        background-color: #f8f9fa;
        width: 30%;
    }
    
    @media print {
        .btn-toolbar, .card-header .btn, .sidebar {
            display: none !important;
        }
    }
</style>
@endsection