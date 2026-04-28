@extends('layouts.app')

@section('content')
<div class="admin-page">

    <div class="admin-header">
        <h1>Laporan Kehadiran</h1>
    </div>

    <div class="admin-card">

        <!-- FILTER -->
        <div class="toolbar-right mb-3">
            <select id="bulan">
                @foreach(range(1,12) as $b)
                    <option value="{{ $b }}" {{ now()->month == $b ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>

            <select id="tahun">
                @for($y = now()->year; $y >= 2025; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>

        <div class="table-wrapper">
            <table class="admin-table" id="laporanTable">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    let table = new DataTable('#laporanTable', {
        processing: true,
        serverSide: true,

        ajax: {
            url: "/admin/laporan-data",
            data: function (d) {
                d.bulan = document.getElementById('bulan').value;
                d.tahun = document.getElementById('tahun').value;
            }
        },

        // ✅ INI YANG NAMPILIN 10 / 25 / 50
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],

        layout: {
            topStart: {
                buttons: ['copy', 'excel', 'pdf', 'print']
            },
            topEnd: 'pageLength' // 🔥 ini kuncinya
        },

        columns: [
            { data: 'foto', orderable: false },
            { data: 'nama' },
            { data: 'nip' },
            { data: 'jabatan' },
            { data: 'unit' },
            { data: 'status' },
            { data: 'tanggal' }
        ]
    });
    
    table.ajax.reload();
    document.getElementById('bulan').addEventListener('change', () => table.ajax.reload());
    document.getElementById('tahun').addEventListener('change', () => table.ajax.reload());
});
</script>
@endpush