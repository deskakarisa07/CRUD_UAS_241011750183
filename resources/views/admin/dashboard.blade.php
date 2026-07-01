@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color:#003368;">Selamat Datang, {{ Auth::user()->name }}</h3>
    <p class="text-muted mb-0">Ringkasan kondisi inventaris alat kebersihan kantor.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4" style="background-color:#003368;">
            <i class="bi bi-box-seam fs-2 mb-2"></i>
            <h2 class="fw-bold mb-0">{{ $totalAlat }}</h2>
            <small class="opacity-75">Total Alat</small>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4" style="background-color:#4CAF50;">
            <i class="bi bi-patch-check-fill fs-2 mb-2"></i>
            <h2 class="fw-bold mb-0">{{ $totalBaik }}</h2>
            <small class="opacity-75">Kondisi Baik</small>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4" style="background-color:#f59e0b;">
            <i class="bi bi-exclamation-triangle-fill fs-2 mb-2"></i>
            <h2 class="fw-bold mb-0">{{ $totalRusakRingan }}</h2>
            <small class="opacity-75">Rusak Ringan</small>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4" style="background-color:#dc3545;">
            <i class="bi bi-x-octagon-fill fs-2 mb-2"></i>
            <h2 class="fw-bold mb-0">{{ $totalRusakBerat }}</h2>
            <small class="opacity-75">Rusak Berat</small>
        </div>
    </div>
</div>

<div class="card-app overflow-hidden">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2" style="color:#003368;"></i>Alat Terbaru Ditambahkan</h6>
        <a href="{{ route('admin.alat-kebersihan.index') }}" class="btn btn-sm btn-primary-app">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID Alat</th>
                    <th>Nama Alat</th>
                    <th>Jenis</th>
                    <th>Kondisi</th>
                    <th>Lokasi Penyimpanan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemTerbaru as $item)
                <tr>
                    <td class="ps-4 fw-semibold text-muted">{{ $item->id_alat }}</td>
                    <td class="fw-bold">{{ $item->nama_alat }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>
                        @if($item->kondisi == 'Baik')
                            <span class="badge bg-success-subtle text-success badge-kondisi">{{ $item->kondisi }}</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning badge-kondisi">{{ $item->kondisi }}</span>
                        @endif
                    </td>
                    <td>{{ $item->lokasi_penyimpanan }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data alat kebersihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
