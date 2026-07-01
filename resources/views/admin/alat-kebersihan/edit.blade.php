@extends('layouts.admin')

@section('title', 'Edit Alat')
@section('page-title', 'Edit Alat Kebersihan')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.alat-kebersihan.index') }}" class="text-decoration-none small" style="color:#003368;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Alat
    </a>
</div>

<div class="card-app" style="max-width: 700px;">
    <div class="card-header-custom">
        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square me-2" style="color:#003368;"></i>Form Edit Alat Kebersihan</h6>
    </div>
    <div class="p-4">
        <form action="{{ route('admin.alat-kebersihan.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">ID Alat</label>
                <input type="text" class="form-control" value="{{ $item->id_alat }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" value="{{ old('nama_alat', $item->nama_alat) }}" required>
                @error('nama_alat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Alat</label>
                <input type="text" name="jenis" class="form-control @error('jenis') is-invalid @enderror" value="{{ old('jenis', $item->jenis) }}" required>
                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kondisi Alat</label>
                <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                    @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $opt)
                        <option value="{{ $opt }}" {{ old('kondisi', $item->kondisi) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                <input type="text" name="lokasi_penyimpanan" class="form-control @error('lokasi_penyimpanan') is-invalid @enderror" value="{{ old('lokasi_penyimpanan', $item->lokasi_penyimpanan) }}" required>
                @error('lokasi_penyimpanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Alat</label>
                @if($item->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $item->gambar) }}" class="rounded border" style="max-height: 150px;" alt="{{ $item->nama_alat }}">
                    </div>
                @endif
                <input type="file" name="gambar" id="gambar-input" class="form-control @error('gambar') is-invalid @enderror" accept="image/jpeg,image/jpg,image/png">
                <div class="form-text">Kosongkan jika tidak ingin mengganti foto. Format JPG/JPEG/PNG, maksimal 2 MB.</div>
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <img id="preview-gambar" src="#" alt="Preview" class="mt-3 rounded border d-none" style="max-height: 180px;">
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.alat-kebersihan.index') }}" class="btn btn-light border me-2">Batal</a>
                <button type="submit" class="btn btn-primary-app">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('gambar-input').addEventListener('change', function (e) {
    var preview = document.getElementById('preview-gambar');
    var file = e.target.files[0];
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }
});
</script>
@endpush
