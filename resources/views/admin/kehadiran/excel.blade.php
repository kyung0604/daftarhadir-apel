<table border="1">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIP/NIK</th>
            <th>Status</th>
            <th>Jarak Lokasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
            <tr>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->nomor_identitas }}</td>
                <td>{{ ucfirst($row->status_kehadiran) }}</td>

                <td>
                    @foreach($lokasiList as $lokasi)
                        @php
                            $R = 6371000;
                            $dLat = deg2rad($lokasi->latitude - $row->latitude);
                            $dLon = deg2rad($lokasi->longitude - $row->longitude);

                            $a = sin($dLat/2)*sin($dLat/2) +
                                 cos(deg2rad($row->latitude)) *
                                 cos(deg2rad($lokasi->latitude)) *
                                 sin($dLon/2)*sin($dLon/2);

                            $jarak = $R * 2 * atan2(sqrt($a), sqrt(1-$a));
                        @endphp

                        {{ round($jarak) }} m - {{ $lokasi->nama }}<br>
                    @endforeach
                </td>
            </tr>
        @endforeach
    </tbody>
</table>