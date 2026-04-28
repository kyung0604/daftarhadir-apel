@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-header">
        <h1>Edit Lokasi</h1>
    </div>

    <div class="form-container">
        <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lokasi</label>
                <input type="text" name="nama" value="{{ $lokasi->nama }}">
            </div>

            <div id="map" class="map-box"></div>

            <div class="form-group">
                <label>Radius (meter)</label>
                <input type="number" name="radius" value="{{ $lokasi->radius }}">
            </div>

            <input type="hidden" name="latitude" id="latitude" value="{{ $lokasi->latitude }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ $lokasi->longitude }}">

            <button class="btn-primary">Update</button>
        </form>
    </div>
</div>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const lat = {{ $lokasi->latitude }};
    const lng = {{ $lokasi->longitude }};

    const map = L.map('map').setView([lat, lng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
        .addTo(map);

    let marker = L.marker([lat, lng]).addTo(map);

    // 🔥 penting biar map muncul normal
    setTimeout(() => {
        map.invalidateSize();
    }, 200);

    map.on('click', function(e){
        if(marker) map.removeLayer(marker);

        marker = L.marker(e.latlng).addTo(map);

        document.getElementById('latitude').value = e.latlng.lat;
        document.getElementById('longitude').value = e.latlng.lng;
    });
});
</script>
@endsection