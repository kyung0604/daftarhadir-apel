@extends('layouts.app')

@section('content')
<div class="admin-page">

    <div class="admin-header">
        <h1>Edit Unit Kerja</h1>
    </div>

    <div class="form-container">
        <form action="{{ route('unit.update', $unit->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Unit</label>
                <input type="text" name="nama" value="{{ $unit->nama }}">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="aktif" {{ $unit->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $unit->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <button class="btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection