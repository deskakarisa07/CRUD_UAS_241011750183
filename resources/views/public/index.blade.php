<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Alat Kebersihan Kantor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Inventory Clean-Office</a>
        <div>
            @auth
                <a href="{{ route('admin.index') }}" class="btn btn-warning btn-sm px-3 fw-semibold">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Login Admin</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Data Alat Kebersihan Kantor</h2>
        <p class="text-muted">Informasi ketersediaan sarana dan prasarana kebersihan gedung kantor internal</p>
    </div>

    <div class="row g-4">
        @forelse($items as $item)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                    @if($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span>Tidak Ada Foto</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-1">{{ $item->nama_alat }}</h5>
                        <p class="badge bg-secondary mb-3">{{ $item->jenis }}</p>
                        <table class="table table-sm table-borderless small mb-0">
                            <tr>
                                <td class="text-muted p-0" width="40%">Kondisi</td>
                                <td class="p-0 fw-semibold text-end">: {{ $item->kondisi }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted p-0">Lokasi</td>
                                <td class="p-0 fw-semibold text-end">: {{ $item->lokasi_penyimpanan }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center my-5">
                <div class="alert alert-warning d-inline-block px-5">Belum ada data alat kebersihan yang diinputkan.</div>
            </div>
        @endforelse
    </div>
</div>
</body>
</html>