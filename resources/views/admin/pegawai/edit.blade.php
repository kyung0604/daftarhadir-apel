@extends('layouts.app')

@section('content')
<div class="admin-page">

    <div class="admin-header">
        <h1>Edit Pegawai</h1>
        <p>Update data pegawai</p>
    </div>

    <div class="form-container">
        <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>⚠️ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $pegawai->nama) }}" required>
                </div>

                <div class="form-group">
                    <label>NIP / NIK</label>
                    <input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" required>
                </div>

                <div class="form-group full">
                    <label>Jenis Kelamin</label>
                    <div class="gender-group">
                        <label class="gender-item">
                            <input type="radio" name="jenis_kelamin" value="L"
                                {{ $pegawai->jenis_kelamin == 'L' ? 'checked' : '' }}>
                            <span>Laki-laki</span>
                        </label>

                        <label class="gender-item">
                            <input type="radio" name="jenis_kelamin" value="P"
                                {{ $pegawai->jenis_kelamin == 'P' ? 'checked' : '' }}>
                            <span>Perempuan</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}">
                </div>

                <div class="form-group">
                    <label>Unit Kerja</label>

                    <select name="unit_kerja" class="input-text" required>
                        <option value="">-- Pilih Unit Kerja --</option>

                        @foreach($unitList as $unit)
                            <option value="{{ $unit->id }}"
                                {{ $pegawai->unit_kerja == $unit->id ? 'selected' : '' }}>
                                {{ $unit->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="aktif" {{ $pegawai->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $pegawai->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <button class="btn-primary">💾 Update</button>
                <a href="{{ route('pegawai.index') }}" class="btn-secondary">Batal</a>
            </div>

        </form>
    </div>
</div>
@endsection