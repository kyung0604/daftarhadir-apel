@extends('layouts.app')

@section('content')
<div class="admin-page">

    <div class="admin-header">
        <h1>Master Unit Kerja</h1>

        <a href="{{ route('unit.create') }}" class="btn-primary">
            + Tambah
        </a>
    </div>

    <div class="admin-card">

        

        <table class="admin-table" id="unitTable">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Bidang / Bagian / Seksi / Instalasi</th>
                    <th width="120">Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
        </table>

        

    </div>
</div>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    new DataTable('#unitTable', {
        processing: true,
        serverSide: true,
        ajax: "/admin/unit-data",

        columns: [
            { data: 'no', orderable: false },
            { data: 'nama', orderable: true },
            { data: 'status', orderable: true },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });

    // ✅ CONFIRM DELETE (WAJIB buat DataTables)
    document.addEventListener('click', function (e) {
        if (e.target.closest('.btn-confirm-delete')) {

            let button = e.target.closest('.btn-confirm-delete');
            let form = button.closest('form');

            if (confirm('Yakin mau hapus data ini?')) {
                form.submit();
            }
        }
    });

});
</script>
@endpush
@endsection