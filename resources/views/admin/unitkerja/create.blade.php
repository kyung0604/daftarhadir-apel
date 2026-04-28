@extends('layouts.app')

@section('content')
<div class="admin-page">

    <div class="admin-header">
        <h1>Tambah Unit Kerja</h1>
    </div>

    <div class="form-container">
        <form action="{{ route('unit.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Unit</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <button class="btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection