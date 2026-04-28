@php
function hitungJarak($lat1, $lon1, $lat2, $lon2) {
    $R = 6371000;

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) *
         cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);

    return $R * 2 * atan2(sqrt($a), sqrt(1-$a));
}

function formatJarak($m) {
    return $m >= 1000
        ? round($m/1000, 2) . ' km'
        : round($m) . ' m';
}
@endphp
@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="detail-header">
        <div>
            <h1>Detail Kehadiran Apel</h1>
            <p>Apel tanggal {{ $tanggal }}</p>
        </div>

        
    </div>

    <div class="admin-card">
        <div class="table-wrapper">
            <table class="admin-table" id="detailTable">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th style="width:180px">Nama</th>
                        <th style="width:160px">NIP / NIK</th>
                        <th style="width:120px">Jenis Kelamin</th>
                        <th style="width:180px">Jabatan</th>
                        <th style="width:200px">Unit Kerja</th>
                        <th style="width:250px">Lokasi</th>
                        <th style="width:100px">Status</th>
                        <th class="no-export" style="width:90px">Foto</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($kehadiran as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama }}</td>

                            <td>{{ $item->nomor_identitas }}</td>

                            <td>
                                {{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </td>

                            <td>{{ $item->jabatan }}</td>

                            <td>{{ $item->unit_kerja }}</td>

                            <td class="lokasi-list">
                                @foreach($lokasiList as $lokasi)
                                    @php
                                        $jarak = hitungJarak(
                                            $item->latitude,
                                            $item->longitude,
                                            $lokasi->latitude,
                                            $lokasi->longitude
                                        );
                                    @endphp

                                    <div class="lokasi-item">
                                        📍 {{ formatJarak($jarak) }} dari {{ $lokasi->nama }}
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                <span class="status-badge status-{{ $item->status_kehadiran }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status_kehadiran)) }}
                                </span>
                            </td>

                            <td class="no-export">
                                @if($item->foto_apel)
                                    <img src="{{ $item->foto_apel }}" class="foto-table" alt="Foto">
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    new DataTable('#detailTable', {
        paging: true,
        searching: true,
        ordering: true,

        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],

        layout: {
            topStart: {
                buttons: ['copy', 'excel', 'pdf', 'print']
            }
        },

        buttons: [
            {
                extend: 'copy',
                exportOptions: {
                    columns: ':not(.no-export)',
                    format: {
                        body: function (data) {
                            return $(data).text();
                        }
                    }
                }
            },
            {
                extend: 'excel',
                title: 'Detail Kehadiran Apel - {{ $tanggal }}',
                exportOptions: {
                    columns: ':not(.no-export)',
                    format: {
                        body: function (data) {
                            return $(data).text();
                        }
                    }
                }
            },
            {
                extend: 'pdf',
                title: '', // penting!

                orientation: 'landscape',
                pageSize: 'A4',

                exportOptions: {
                    columns: ':not(.no-export)',
                    format: {
                        body: function (data) {
                            return $(data).text();
                        }
                    }
                },

                customize: function (doc) {

                    // HAPUS TITLE DEFAULT
                    doc.content.splice(0, 1);

                    // TAMBAH HEADER SENDIRI
                    doc.content.unshift(
                        {
                            text: 'RSUD Sidoarjo Barat',
                            style: 'header'
                        },
                        {
                            text: 'Laporan Kehadiran Apel',
                            margin: [0, 5, 0, 5]
                        },
                        {
                            text: 'Tanggal: {{ $tanggal }}',
                            margin: [0, 0, 0, 10]
                        }
                    );

                    doc.styles.header = {
                        fontSize: 14,
                        bold: true,
                        alignment: 'center'
                    };
                }
            },
            {
                extend: 'print',
                title: 'Detail Kehadiran Apel - {{ $tanggal }}',
                exportOptions: {
                    columns: ':not(.no-export)',
                    format: {
                        body: function (data) {
                            return $(data).text();
                        }
                    }
                }
            }
        ]
    });

});
</script>
@endpush
@endsection