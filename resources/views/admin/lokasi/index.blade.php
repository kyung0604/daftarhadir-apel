@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-header lokasi-header">
        <div>
            <h1>Master Lokasi</h1>
            <p>Kelola titik lokasi presensi</p>
        </div>

        <a href="{{ route('lokasi.create') }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Tambah Lokasi
        </a>
    </div>

    <div class="admin-card lokasi-card">
        <div class="table-wrapper">
            <table class="admin-table" id="lokasiTable">
                <thead>
                    <tr>
                        <th>Nama Lokasi</th>
                        <th>Koordinat</th>
                        <th>Radius</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    new DataTable('#lokasiTable', {
        processing: true,
        serverSide: true,
        ajax: "/admin/lokasi-data",

        columns: [
            { data: 'nama' },
            { data: 'koordinat' },
            { data: 'radius' },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });

    // ✅ CONFIRM DELETE
    document.addEventListener('click', function (e) {
        if (e.target.closest('.btn-confirm-delete')) {

            let button = e.target.closest('.btn-confirm-delete');
            let form = button.closest('form');

            if (confirm('Yakin mau hapus lokasi ini?')) {
                form.submit();
            }
        }
    });

});
</script>
@endpush
@endsection