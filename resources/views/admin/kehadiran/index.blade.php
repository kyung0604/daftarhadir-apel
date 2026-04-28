@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-header">
        <div>
            <h1>Data Kehadiran Apel</h1>
            <p>Rekap kehadiran apel RSUD Sidoarjo Barat</p>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-toolbar">
            <div class="table-info">
                Total Acara Apel: <strong>{{ $apel->total() }}</strong>
            </div>

            <div class="toolbar-right">
                <form method="GET" class="filter-form">
                    <select name="bulan" onchange="this.form.submit()">
                        @foreach([
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ] as $key => $label)
                            <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <select name="tahun" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= 2025; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </form>

                
            </div>
        </div>

        <div class="table-wrapper">
            <table class="admin-table" id="kehadiranTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Jumlah Hadir</th>
                        <th>Tidak Hadir</th>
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
    new DataTable('#kehadiranTable', {
        processing: true,
        serverSide: true,
        ajax: {
            url: "/admin/kehadiran-data",
            data: function (d) {
                d.bulan = document.querySelector('[name=bulan]').value;
                d.tahun = document.querySelector('[name=tahun]').value;
            }
        },

        columns: [
            { data: 'tanggal' },
            { data: 'judul', orderable: false },
            { data: 'hadir', orderable: false },
            { data: 'tidak_hadir', orderable: false },
            { data: 'aksi', orderable: false }
        ]
    });
});
</script>
@endpush
@endsection