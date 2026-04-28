@extends('layouts.app')
                        <th>Unit Kerja</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kehadiran as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                        <td>
                            <div class="nama-wrap">
                                <strong>{{ $item->nama }}</strong>
                                <span>{{ $item->jabatan }}</span>
                            </div>
                        </td>
                        <td>{{ $item->nomor_identitas }}</td>
                        <td>
                            <span class="status-badge status-{{ $item->status_kehadiran }}">
                                {{ str_replace('_', ' ', ucfirst($item->status_kehadiran)) }}
                            </span>
                        </td>
                        <td>{{ $item->unit_kerja }}</td>
                        <td>
                            @if($item->latitude && $item->longitude)
                                {{ $item->latitude }}, {{ $item->longitude }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.kehadiran.show', $item->id) }}" class="btn-action btn-view">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.kehadiran.edit', $item->id) }}" class="btn-action btn-edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form action="{{ route('admin.kehadiran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#kehadiranTable tbody tr');

        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
@endsection