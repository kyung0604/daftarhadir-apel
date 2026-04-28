@extends('layouts.app')

@section('content')
<div class="admin-page">

    <!-- HEADER -->
    <div class="admin-header pegawai-header">
        <div>
            <h1>Master Pegawai</h1>
            <p>Kelola data pegawai</p>
        </div>

        <a href="{{ route('pegawai.create') }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Tambah Pegawai
        </a>
    </div>


    <!-- TABLE -->
    <div class="admin-card">
        <div class="table-wrapper">
            <table class="admin-table pegawai-table" id="pegawaiTable">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th width="180">NIP / NIK</th>
                        <th width="120">Jenis Kelamin</th>
                        <th>Jabatan</th>
                        <th>Unit Kerja</th>
                        <th width="120">Status</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>

        
    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    let table = new DataTable('#pegawaiTable', {
        processing: true,
        serverSide: true,
        ajax: "/admin/pegawai-data",

        columns: [
            { data: 'no', orderable: false },
            { data: 'nama', orderable: true },
            { data: 'nip', orderable: true },
            { data: 'jenis_kelamin', orderable: true },
            { data: 'jabatan', orderable: true },
            { data: 'unit' },
            { data: 'status', orderable: true },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });

    // ✅ CONFIRM DELETE (WAJIB utk DataTables)
    document.addEventListener('click', function (e) {
        if (e.target.closest('.btn-confirm-delete')) {

            let button = e.target.closest('.btn-confirm-delete');
            let form = button.closest('form');

            if (confirm('Yakin mau hapus data pegawai ini?')) {
                form.submit();
            }
        }
    });

});
</script>
@endsection