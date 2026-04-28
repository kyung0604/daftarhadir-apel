@extends('layouts.app')

@section('content')
<div class="admin-page">

    <div class="admin-header">
        <h1>Tambah Lokasi</h1>
    </div>

    <div class="form-container">
        <form action="{{ route('lokasi.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lokasi</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>Cari Lokasi</label>
                <input type="text" id="searchLokasi" placeholder="Ketik nama tempat / alamat...">
            </div>
            <div id="map" class="map-box"></div>

            <div class="form-group">
                <label>Radius (meter)</label>
                <input type="number" name="radius" value="200">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="text" name="latitude" id="latitude" placeholder="-7.4065" required>
                </div>

                <div class="form-group">
                    <label>Longitude</label>
                    <input type="text" name="longitude" id="longitude" placeholder="112.5849" required>
                </div>
            </div>

            <button class="btn-primary">Simpan</button>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    const map = L.map('map').setView([-7.4065, 112.5849], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    let marker;

    map.on('click', function(e){
        if(marker) map.removeLayer(marker);

        marker = L.marker(e.latlng).addTo(map);

        document.getElementById('latitude').value = e.latlng.lat;
        document.getElementById('longitude').value = e.latlng.lng;
    });
</script>
<script>
document.getElementById('searchLokasi').addEventListener('keydown', function(e){
    if(e.key === 'Enter'){
        e.preventDefault();

        const keyword = this.value;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${keyword}`)
            .then(res => res.json())
            .then(data => {
                if(data.length > 0){
                    const lat = data[0].lat;
                    const lon = data[0].lon;

                    map.setView([lat, lon], 17);

                    if(marker) map.removeLayer(marker);

                    marker = L.marker([lat, lon]).addTo(map);

                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lon;
                } else {
                    alert('Lokasi tidak ditemukan');
                }
            });
    }
});
</script>
<script>
const latInput = document.getElementById('latitude');
const lngInput = document.getElementById('longitude');

// klik map → update input
map.on('click', function(e){
    if(marker) map.removeLayer(marker);

    marker = L.marker(e.latlng).addTo(map);

    latInput.value = e.latlng.lat;
    lngInput.value = e.latlng.lng;
});

// input manual → update map
function updateMapFromInput(){
    const lat = parseFloat(latInput.value);
    const lng = parseFloat(lngInput.value);

    if(!isNaN(lat) && !isNaN(lng)){
        map.setView([lat, lng], 17);

        if(marker) map.removeLayer(marker);

        marker = L.marker([lat, lng]).addTo(map);
    }
}

latInput.addEventListener('change', updateMapFromInput);
lngInput.addEventListener('change', updateMapFromInput);
</script>
<small style="color:#6b7280;">
    Bisa klik peta atau isi manual koordinat
</small>
@endsection