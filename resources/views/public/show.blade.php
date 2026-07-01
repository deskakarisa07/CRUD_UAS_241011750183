@extends('layouts.public')

@section('title', $item->nama_alat)

@section('content')

<div class="container py-5">
    <a href="{{ route('public.home') }}" class="text-decoration-none small mb-4 d-inline-block" style="color:#003368;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
    </a>

    <div class="card-app overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="w-100 h-100" style="object-fit: cover; min-height: 320px;" alt="{{ $item->nama_alat }}">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center w-100 h-100" style="min-height: 320px;">
                        <i class="bi bi-image fs-1 text-muted"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-7">
                <div class="p-4 p-lg-5">
                    <span class="badge mb-3" style="background-color:#4CAF50;">{{ $item->jenis }}</span>
                    <h2 class="fw-bold mb-4" style="color:#003368;">{{ $item->nama_alat }}</h2>

                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted ps-0" style="width: 40%;"><i class="bi bi-upc-scan me-2"></i>ID Alat</td>
                            <td class="fw-semibold">{{ $item->id_alat }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0"><i class="bi bi-tags me-2"></i>Jenis</td>
                            <td class="fw-semibold">{{ $item->jenis }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0"><i class="bi bi-clipboard-check me-2"></i>Kondisi</td>
                            <td>
                                @if($item->kondisi == 'Baik')
                                    <span class="badge bg-success-subtle text-success badge-kondisi">{{ $item->kondisi }}</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning badge-kondisi">{{ $item->kondisi }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0"><i class="bi bi-geo-alt me-2"></i>Lokasi Penyimpanan</td>
                            <td class="fw-semibold">{{ $item->lokasi_penyimpanan }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
