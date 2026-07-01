@extends('layouts.admin')

@section('title', 'Tambah Alat')
@section('page-title', 'Tambah Alat Kebersihan')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.alat-kebersihan.index') }}" class="text-decoration-none small" style="color:#003368;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Alat
    </a>
</div>

<div class="card-app" style="max-width: 700px;">
    <div class="card-header-custom">
        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-plus-circle me-2" style="color:#003368;"></i>Form Tambah Alat Kebersihan</h6>
    </div>
    <div class="p-4">
        <form action="{{ route('admin.alat-kebersihan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" value="{{ old('nama_alat') }}" required>
                @error('nama_alat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Alat</label>
                <input type="text" name="jenis" class="form-control @error('jenis') is-invalid @enderror" value="{{ old('jenis') }}" placeholder="Contoh: Alat Kebersihan Manual" required>
                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kondisi Alat</label>
                <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                    <option value="" disabled {{ old('kondisi') ? '' : 'selected' }}>Pilih kondisi</option>
                    @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $opt)
                        <option value="{{ $opt }}" {{ old('kondisi') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                <input type="text" name="lokasi_penyimpanan" class="form-control @error('lokasi_penyimpanan') is-invalid @enderror" value="{{ old('lokasi_penyimpanan') }}" placeholder="Contoh: Gudang Lantai 1" required>
                @error('lokasi_penyimpanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Alat</label>
                <input type="file" name="gambar" id="gambar-input" class="form-control @error('gambar') is-invalid @enderror" accept="image/jpeg,image/jpg,image/png" required>
                <div class="form-text">Format JPG/JPEG/PNG, maksimal 2 MB.</div>
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <img id="preview-gambar" src="#" alt="Preview" class="mt-3 rounded border d-none" style="max-height: 180px;">
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.alat-kebersihan.index') }}" class="btn btn-light border me-2">Batal</a>
                <button type="submit" class="btn btn-primary-app">
                    <i class="bi bi-save me-1"></i> Simpan Data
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
