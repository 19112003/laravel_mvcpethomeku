@extends('layout.app')

@section('title', 'Detail Transaksi - Pet Home')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-eye me-2"></i>Detail Transaksi
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('transaksis.edit', $transaksi->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <form action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                    <i class="fas fa-trash me-1"></i>Hapus
                </button>
            </form>
        </div>
        <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <!-- Invoice Card -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>Invoice #INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}
                    </h5>
                    <div>
                        @if($transaksi->status == 'pending')
                            <span class="badge bg-warning">
                                <i class="fas fa-clock me-1"></i>Pending
                            </span>
                        @elseif($transaksi->status == 'selesai')
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i>Selesai
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="fas fa-times-circle me-1"></i>Batal
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Header -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">DARI</h6>
                        <strong>Pet Home</strong><br>
                        <p class="mb-1">Sistem Manajemen Pet Home</p>
                        <p class="mb-1">pet@home.com</p>
                        <p class="mb-0">Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted">UNTUK</h6>
                        <strong>{{ $transaksi->user->name }}</strong><br>
                        <p class="mb-1">{{ $transaksi->user->email }}</p>
                        <p class="mb-0">Customer ID: CUST-{{ str_pad($transaksi->user->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
                
                <!-- Invoice Details -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Deskripsi</th>
                                <th width="20%">Tanggal</th>
                                <th width="20%">Harga</th>
                                <th width="20%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>{{ $transaksi->service->nama_service }}</strong><br>
                                    <small class="text-muted">{{ $transaksi->service->deskripsi }}</small>
                                </td>
                                <td>{{ $transaksi->tanggal_order->format('d/m/Y H:i') }}</td>
                                <td>Rp {{ number_format($transaksi->service->harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total</strong></td>
                                <td><strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Payment Status -->
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Status Pembayaran</h6>
                        <div class="d-flex align-items-center">
                            @if($transaksi->status == 'selesai')
                                <div class="me-2">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <strong class="text-success">LUNAS</strong><br>
                                    <small>Transaksi telah selesai dan dibayar</small>
                                </div>
                            @elseif($transaksi->status == 'pending')
                                <div class="me-2">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <strong class="text-warning">MENUNGGU</strong><br>
                                    <small>Menunggu konfirmasi atau pembayaran</small>
                                </div>
                            @else
                                <div class="me-2">
                                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                                </div>
                                <div>
                                    <strong class="text-danger">DIBATALKAN</strong><br>
                                    <small>Transaksi telah dibatalkan</small>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted">Informasi Invoice</h6>
                        <p class="mb-1">
                            <strong>Invoice ID:</strong> INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}
                        </p>
                        <p class="mb-1">
                            <strong>Dibuat:</strong> {{ $transaksi->created_at->format('d/m/Y H:i') }}
                        </p>
                        <p class="mb-0">
                            <strong>Diupdate:</strong> {{ $transaksi->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Customer Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>Informasi Customer
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-3">
                        <div class="avatar-lg" style="
                            width: 100px;
                            height: 100px;
                            background: linear-gradient(135deg, var(--primary-color), #3a56c7);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            color: white;
                            font-size: 2.5rem;
                            font-weight: bold;
                            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
                        ">
                            {{ strtoupper(substr($transaksi->user->name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="col-md-9">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama</th>
                                <td>{{ $transaksi->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $transaksi->user->email }}</td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst($transaksi->user->role) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Bergabung</th>
                                <td>{{ $transaksi->user->created_at->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Total Transaksi</th>
                                <td>
                                    {{ \App\Models\Transaksi::where('user_id', $transaksi->user_id)->count() }} transaksi
                                    <small class="text-muted ms-2">
                                        (Rp {{ number_format(\App\Models\Transaksi::where('user_id', $transaksi->user_id)->sum('total_harga'), 0, ',', '.') }})
                                    </small>
                                </td>
                            </tr>
                        </table>
                        <a href="{{ route('users.show', $transaksi->user_id) }}" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>Lihat Profil Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Service Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-concierge-bell me-2"></i>Informasi Layanan
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="service-icon-lg" style="
                        width: 80px;
                        height: 80px;
                        background: linear-gradient(135deg, var(--success-color), #17a673);
                        border-radius: 15px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto;
                        color: white;
                        font-size: 2rem;
                        box-shadow: 0 5px 15px rgba(28, 200, 138, 0.3);
                    ">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                </div>
                <h5 class="text-center mb-3">{{ $transaksi->service->nama_service }}</h5>
                <table class="table table-sm">
                    <tr>
                        <th>Harga</th>
                        <td class="text-end">
                            <strong class="text-success">
                                Rp {{ number_format($transaksi->service->harga, 0, ',', '.') }}
                            </strong>
                        </td>
                    </tr>
                    <tr>
                        <th>ID Layanan</th>
                        <td class="text-end">SERV-{{ str_pad($transaksi->service->id, 6, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td class="text-end">
                            <small class="text-muted">
                                {{ Str::limit($transaksi->service->deskripsi, 30) }}
                            </small>
                        </td>
                    </tr>
                    <tr>
                        <th>Total Penggunaan</th>
                        <td class="text-end">
                            {{ \App\Models\Transaksi::where('service_id', $transaksi->service_id)->count() }} transaksi
                        </td>
                    </tr>
                </table>
                <a href="{{ route('services.show', $transaksi->service_id) }}" 
                   class="btn btn-outline-success btn-sm w-100">
                    <i class="fas fa-external-link-alt me-1"></i>Lihat Detail Layanan
                </a>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <!-- Status Update Form -->
                    <form action="{{ route('transaksis.updateStatus', $transaksi->id) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small">Ubah Status:</label>
                        </div>
                        <div class="btn-group w-100" role="group">
                            <button type="submit" name="status" value="pending" 
                                    class="btn btn-outline-warning {{ $transaksi->status == 'pending' ? 'active' : '' }}">
                                <i class="fas fa-clock"></i>
                            </button>
                            <button type="submit" name="status" value="selesai" 
                                    class="btn btn-outline-success {{ $transaksi->status == 'selesai' ? 'active' : '' }}">
                                <i class="fas fa-check"></i>
                            </button>
                            <button type="submit" name="status" value="batal" 
                                    class="btn btn-outline-danger {{ $transaksi->status == 'batal' ? 'active' : '' }}">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </form>
                    
                    <button class="btn btn-outline-primary" onclick="printInvoice()">
                        <i class="fas fa-print me-1"></i>Cetak Invoice
                    </button>
                    <button class="btn btn-outline-info" onclick="copyInvoiceLink()">
                        <i class="fas fa-link me-1"></i>Salin Link
                    </button>
                    <a href="#" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#duplicateModal">
                        <i class="fas fa-copy me-1"></i>Duplikat Transaksi
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Timeline -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Timeline Transaksi
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="mb-0">Transaksi Dibuat</h6>
                            <small class="text-muted">{{ $transaksi->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker 
                            @if($transaksi->status == 'selesai') bg-success
                            @elseif($transaksi->status == 'batal') bg-danger
                            @else bg-warning @endif">
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-0">Status: {{ ucfirst($transaksi->status) }}</h6>
                            <small class="text-muted">{{ $transaksi->updated_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    @if($transaksi->status == 'selesai')
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="mb-0">Pembayaran Diterima</h6>
                            <small class="text-muted">Sistem otomatis</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Duplikat -->
<div class="modal fade" id="duplicateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Duplikat Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menduplikasi transaksi ini?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Transaksi baru akan dibuat dengan data yang sama, kecuali tanggal order akan diatur ke waktu saat ini.
                </div>
            </div>
            <div class="modal-footer">
                <form action="{{ route('transaksis.duplicate', $transaksi->id) }}" method="POST">
                    @csrf
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Duplikat</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function printInvoice() {
        const printContent = document.querySelector('.card').outerHTML;
        const originalContent = document.body.innerHTML;
        
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        window.location.reload();
    }
    
    function copyInvoiceLink() {
        const url = window.location.href;
        
        navigator.clipboard.writeText(url)
            .then(() => {
                alert('Link transaksi telah disalin ke clipboard!');
            })
            .catch(err => {
                console.error('Gagal menyalin:', err);
                alert('Gagal menyalin link');
            });
    }
    
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection

@section('styles')
<style>
    .avatar-lg {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--primary-color), #3a56c7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 2.5rem;
        font-weight: bold;
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
    }
    
    .service-icon-lg {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--success-color), #17a673);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 2rem;
        box-shadow: 0 5px 15px rgba(28, 200, 138, 0.3);
    }
    
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline:before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid white;
    }
    
    .timeline-content {
        margin-left: 10px;
    }
    
    .table th {
        background-color: #f8f9fa;
    }
    
    .btn-group .btn.active {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    
    @media print {
        .btn-toolbar, .sidebar, .card-header .btn, .quick-actions {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection