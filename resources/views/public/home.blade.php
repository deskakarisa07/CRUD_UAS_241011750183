@extends('layouts.public')

@section('title', 'Beranda')

@section('content')

<section class="py-5" style="background: linear-gradient(135deg, #003368 0%, #00509e 100%);">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 text-white">
                <h1 class="fw-bold display-6 mb-3">Sistem Informasi Inventaris Alat Kebersihan Kantor</h1>
                <p class="lead opacity-75 mb-4">
                    Pantau ketersediaan, kondisi, dan lokasi penyimpanan seluruh alat kebersihan kantor secara real-time dan transparan.
                </p>
                <a href="#daftar-alat" class="btn btn-secondary-app btn-lg px-4 fw-semibold">
                    <i class="bi bi-search me-1"></i> Lihat Daftar Alat
                </a>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card-app bg-white p-4 text-center">
                            <i class="bi bi-box-seam fs-1 mb-2" style="color:#003368;"></i>
                            <h2 class="fw-bold mb-0" style="color:#003368;">{{ $totalAlat }}</h2>
                            <small class="text-muted">Total Alat</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card-app bg-white p-4 text-center">
                            <i class="bi bi-patch-check-fill fs-1 mb-2" style="color:#4CAF50;"></i>
                            <h2 class="fw-bold mb-0" style="color:#4CAF50;">{{ $totalBaik }}</h2>
                            <small class="text-muted">Kondisi Baik</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="daftar-alat" class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color:#003368;">Data Alat Kebersihan Kantor</h2>
        <p class="text-muted">Informasi ketersediaan sarana dan prasarana kebersihan gedung kantor internal</p>
    </div>

    <div class="row g-4">
        @forelse($items as $item)
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('public.show', $item->id) }}" class="text-decoration-none">
                    <div class="card-app h-100 overflow-hidden">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" style="height: 190px; object-fit: cover;" alt="{{ $item->nama_alat }}">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 190px;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                        @endif
                        <div class="p-3">
                            <span class="badge mb-2" style="background-color:#4CAF50;">{{ $item->jenis }}</span>
                            <h6 class="fw-bold mb-1 text-dark">{{ $item->nama_alat }}</h6>
                            <p class="small text-muted mb-0">
                                <i class="bi bi-geo-alt me-1"></i>{{ $item->lokasi_penyimpanan }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center my-5">
                <div class="alert alert-warning d-inline-block px-5">Belum ada data alat kebersihan yang diinputkan.</div>
            </div>
        @endforelse
    </div>
</section>

@endsection
