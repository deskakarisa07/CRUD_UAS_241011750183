@extends('layouts.admin')

@section('title', 'Data Alat')
@section('page-title', 'Data Alat Kebersihan')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#003368;">Pengelolaan Inventaris Alat Kebersihan</h3>
        <p class="text-muted small mb-0">Kelola data alat kebersihan kantor: tambah, ubah, dan hapus.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.alat-kebersihan.create') }}" class="btn btn-primary-app px-3 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Tambah Alat
        </a>
        <a href="{{ route('admin.alat-kebersihan.export-pdf') }}" class="btn btn-secondary-app px-3 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-pdf"></i> Cetak Laporan
        </a>
    </div>
</div>

<div class="card-app overflow-hidden">
    <div class="card-header-custom">
        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2" style="color:#003368;"></i>Daftar Alat Kebersihan</h6>
    </div>

    <div class="table-responsive">
        <table id="tabel-alat" class="table table-striped table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th>ID Alat</th>
                    <th>Gambar</th>
                    <th>Nama Alat</th>
                    <th>Jenis</th>
                    <th>Kondisi</th>
                    <th>Lokasi Penyimpanan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function () {
    $('#tabel-alat').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.alat-kebersihan.datatable") }}',
        columns: [
            { data: 'id_alat', name: 'id_alat' },
            { data: 'gambar_thumb', name: 'gambar_thumb', orderable: false, searchable: false },
            { data: 'nama_alat', name: 'nama_alat' },
            { data: 'jenis', name: 'jenis' },
            {
                data: 'kondisi',
                name: 'kondisi',
                render: function (data) {
                    var cls = data === 'Baik' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning';
                    return '<span class="badge ' + cls + ' badge-kondisi">' + data + '</span>';
                }
            },
            { data: 'lokasi_penyimpanan', name: 'lokasi_penyimpanan' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' },
        ]
    });

    $('#tabel-alat').on('click', '.btn-delete', function () {
        var url = $(this).data('url');

        Swal.fire({
            title: 'Hapus data ini?',
            text: 'Data dan gambar yang sudah dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                var form = $('<form>', { action: url, method: 'POST' });
                form.append('@csrf');
                form.append('@method('DELETE')');
                $('body').append(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush
