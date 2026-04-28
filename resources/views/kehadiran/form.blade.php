<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apel RSUD Sidoarjo Barat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite('resources/css/app.css')
</head>
@if(session('success'))
    <div class="toast-success" id="toastSuccess">
        <div class="toast-icon">✓</div>
        <div class="toast-text">
            <strong>Berhasil</strong>
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif
<body class="bg-page">

    <header class="topbar">
        <div class="wrapper topbar-content">
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo RSUD">

                <div>
                    <h1>DAFTAR HADIR ELEKTRONIK</h1>
                    <span>Apel RSUD Sidoarjo Barat</span>
                </div>
            </div>

            <div class="header-actions">
                <div class="dropdown">
                    <button type="button" class="header-link dropdown-toggle">
                        <i class="fa-solid fa-gear"></i>
                        Opsi
                    </button>
                        <div class="dropdown-menu">
                            @guest
                                <a href="{{ route('login') }}" class="dropdown-item">
                                    <i class="fa-solid fa-right-to-bracket"></i>
                                    Login Admin
                                </a>
                            @endguest

                            @auth
                                <a href="{{ route('admin.kehadiran.index') }}" class="dropdown-item">
                                    <i class="fa-solid fa-gauge"></i>
                                    Dashboard Admin
                                </a>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="width:100%;border:none;background:none;text-align:left;">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                        Logout
                                    </button>
                                </form>
                            @endauth
                        </div>
                </div>
            </div>
        </div>
    </header>

    <main class="wrapper page-content">
        <div class="form-card">

            <div class="form-header">
                <h2>Silakan Mengisi Daftar Kehadiran</h2>
                <p>Isi data di bawah sesuai identitas dan status kehadiran apel.</p>
            </div>
            <form action="{{ route('kehadiran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid-2">
                    <div class="form-group">
                        <label>Tanggal Kehadiran</label>
                        <input type="text" value="{{ now()->translatedFormat('l, d F Y') }}" readonly>
                    </div>
                </div>

                <div class="grid-identitas">
                    <div class="form-group">
                        <label>Identitas</label>

                        <div class="identity-row">
                            <select name="jenis_identitas" id="jenis_identitas">
                                <option value="nip">NIP</option>
                                <option value="nik">NIK</option>
                            </select>

                            <input type="text"
                                name="nomor_identitas"
                                id="nomor_identitas"
                                placeholder="Masukkan NIP / NIK">

                            <button type="button" class="btn-cari">
                                Cari Data Saya
                            </button>
                        </div>

                        <small class="helper-text" id="helper_text">
                            Jika memilih NIP, data pegawai dapat dicari otomatis.
                        </small>
                    </div>
                </div>

                <div class="grid-1">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" id="nama">
                    </div>
                </div>

                <div class="grid-1">
                    <div class="form-group">
                        <label>Jenis Kelamin</label>

                        <div class="gender-group">
                            <label class="gender-card">
                                <input type="radio" name="jenis_kelamin" value="L">
                                <span class="gender-dot"></span>
                                <span>Laki-laki</span>
                            </label>

                            <label class="gender-card">
                                <input type="radio" name="jenis_kelamin" value="P">
                                <span class="gender-dot"></span>
                                <span>Perempuan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan">
                    </div>

                    <div class="form-group">
                        <label>Bidang / Bagian / Seksi / Instalasi</label>
                        <select name="unit_kerja">
                            <option value="">-- Pilih Unit Kerja --</option>
                            @foreach($unitList as $unit)
                                @if($unit->status == 'aktif')
                                    <option value="{{ $unit->nama }}">{{ $unit->nama }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                <input type="hidden" name="jarak_meter" id="jarak_meter">
                <div class="grid-1">
                    <div class="form-group">
                        <label>Hadir Apel?</label>
                        @php
                            $now = \Carbon\Carbon::now('Asia/Jakarta');
                            $bolehHadir = false;

                            // hanya boleh hadir antara 07:20 - 07:50
                            if ($now->format('H:i') >= '07:20' && $now->format('H:i') <= '07:50') {
                                $bolehHadir = true;
                            }
                        @endphp
                        <select name="status_kehadiran" id="status_kehadiran" required>
                            <option value="">-- Pilih Status --</option>

                            <option value="hadir" id="optionHadir" {{ !$bolehHadir ? 'disabled' : '' }}>
                                Hadir
                            </option>
                            <option value="terlambat">Terlambat</option>
                            <option value="pelayanan">Pelayanan</option>
                            <option value="dinas_luar">Dinas Luar</option>
                            <option value="cuti">Cuti</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                        </select>

                        <small id="statusInfo" style="display:block;margin-top:8px;color:#d97706;font-size:13px;">
                            Menunggu pengecekan lokasi...
                        </small>
                            @if(!$bolehHadir)
                                Status hadir hanya tersedia pukul 07:20 - 07:50 WIB.
                            @endif
                        </small>
                    </div>
                </div>

                <div class="grid-1 hidden" id="surat_section">
                    <div class="form-group">
                        <label>Upload Surat Keterangan</label>
                        <input type="file" name="surat_keterangan" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>

                <div class="grid-1 hidden" id="laporan_section">
                    <div class="form-group">
                        <label>Upload Laporan Dinas Luar</label>
                        <input type="file" name="laporan_dinas_luar" accept=".pdf,.doc,.docx">
                    </div>
                </div>

                <div class="grid-1">
                    <div class="form-group">
                        <label>Foto Apel</label>

                        <div class="camera-box">
                            <video id="cameraPreview" autoplay playsinline></video>
                            <canvas id="cameraCanvas" class="hidden"></canvas>

                            <input type="hidden" name="foto_base64" id="foto_base64">

                            <div class="camera-actions">
                                <button type="button" id="btnAmbil" class="btn-camera">
                                    Ambil Foto
                                </button>

                                <button type="button" id="btnUlang" class="btn-camera-outline hidden">
                                    Ulangi Foto
                                </button>
                            </div>

                            <small class="helper-text">
                                Foto diambil langsung dari kamera perangkat.
                            </small>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <div class="lokasi-box" id="lokasi_info">
                    Mengambil lokasi saat ini...
                </div>

                <button type="submit" class="btn-submit">
                    Kirim Kehadiran
                </button>
            </form>
        </div>
    </main>
    <script>
/* ===============================
   🔥 CONFIG
=================================*/
const lokasiApel = @json($lokasiApel);


/* ===============================
   📏 FORMAT JARAK
=================================*/
function formatJarak(distance) {
    if (distance >= 1000) {
        return (distance / 1000).toFixed(2) + ' km';
    }
    return Math.round(distance) + ' m';
}


/* ===============================
   📐 HITUNG JARAK (HAVERSINE)
=================================*/
function getDistance(lat1, lon1, lat2, lon2) {
    const R = 6371000;

    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;

    const a =
        Math.sin(dLat/2) * Math.sin(dLat/2) +
        Math.cos(lat1 * Math.PI/180) *
        Math.cos(lat2 * Math.PI/180) *
        Math.sin(dLon/2) * Math.sin(dLon/2);

    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}


/* ===============================
   📍 VALIDASI STATUS HADIR
=================================*/
function updateStatusHadir(distance) {

    const optionHadir = document.getElementById('optionHadir');
    const statusSelect = document.getElementById('status_kehadiran');
    const info = document.getElementById('statusInfo');

    const batasRadius = lokasiApel.radius || 75;

    const now = new Date();
    const jam = now.getHours().toString().padStart(2,'0') + ':' +
                now.getMinutes().toString().padStart(2,'0');

    const bolehJam = (jam >= '07:20' && jam <= '07:50');

    // ❌ di luar jam
    if (!bolehJam) {
        optionHadir.disabled = true;

        info.innerHTML = `
            Hadir hanya pukul 07:20 - 07:50 <br>
            Jarak Anda ${formatJarak(distance)} dari lokasi apel
        `;
        info.style.color = 'orange';
        return;
    }

    // ❌ di luar radius
    if (distance > batasRadius) {
        optionHadir.disabled = true;

        if (statusSelect.value === 'hadir') {
            statusSelect.value = '';
        }

        info.innerHTML = `
            Anda di luar lokasi apel <br>
            (${formatJarak(distance)})
        `;
        info.style.color = 'red';

        showToast();
        return;
    }

    // ✅ valid
    optionHadir.disabled = false;
    info.innerHTML = 'Dalam radius lokasi apel ✔';
    info.style.color = 'green';
}


/* ===============================
   📡 AMBIL GPS
=================================*/
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function(position) {

            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            // simpan ke form
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            // hitung jarak ke lokasi apel
            const distance = getDistance(
                lat,
                lng,
                lokasiApel.latitude,
                lokasiApel.longitude
            );

            // simpan jarak
            document.getElementById('jarak_meter').value = distance;

            // tampilkan info
            document.getElementById('lokasi_info').innerHTML =
                `${formatJarak(distance)} dari ${lokasiApel.nama}`;

            // validasi hadir
            updateStatusHadir(distance);

            console.log('Jarak ke lokasi apel:', distance);

        },
        function() {
            document.getElementById('lokasi_info').innerHTML =
                'Lokasi gagal diambil. Aktifkan GPS.';
        }
    );
}


/* ===============================
   📂 TOGGLE UPLOAD FILE
=================================*/
const status = document.getElementById('status_kehadiran');
const suratSection = document.getElementById('surat_section');
const laporanSection = document.getElementById('laporan_section');

status.addEventListener('change', function () {

    suratSection.classList.add('hidden');
    laporanSection.classList.add('hidden');

    if (this.value === 'dinas_luar') {
        suratSection.classList.remove('hidden');
        laporanSection.classList.remove('hidden');
    }

    if (this.value === 'izin' || this.value === 'cuti') {
        suratSection.classList.remove('hidden');
    }
});


/* ===============================
   📷 CAMERA
=================================*/
const video = document.getElementById('cameraPreview');
const canvas = document.getElementById('cameraCanvas');
const fotoBase64 = document.getElementById('foto_base64');
const btnAmbil = document.getElementById('btnAmbil');
const btnUlang = document.getElementById('btnUlang');

let stream;

async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment' },
            audio: false
        });

        video.srcObject = stream;
    } catch {
        alert('Kamera tidak dapat diakses');
    }
}

startCamera();

btnAmbil.addEventListener('click', function () {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0);

    const image = canvas.toDataURL('image/jpeg');
    fotoBase64.value = image;

    video.classList.add('hidden');
    canvas.classList.remove('hidden');

    btnAmbil.classList.add('hidden');
    btnUlang.classList.remove('hidden');

    stream.getTracks().forEach(track => track.stop());
});

btnUlang.addEventListener('click', function () {
    canvas.classList.add('hidden');
    video.classList.remove('hidden');

    btnUlang.classList.add('hidden');
    btnAmbil.classList.remove('hidden');

    fotoBase64.value = '';
    startCamera();
});


/* ===============================
   🔔 TOAST
=================================*/
let toastShown = false;

function showToast() {
    if (toastShown) return;

    const toast = document.getElementById('toastLokasi');
    toast.classList.remove('hidden');

    toastShown = true;

    setTimeout(() => {
        toast.classList.add('hidden');
        toastShown = false;
    }, 3000);
}


/* ===============================
   🔍 AUTO FILL NIP
=================================*/
document.querySelector('.btn-cari').addEventListener('click', function () {

    let nip = document.getElementById('nomor_identitas').value;

    if (!nip) {
        alert('Isi NIP dulu');
        return;
    }

    fetch(`/pegawai-by-nip?nip=${nip}`)
        .then(res => res.json())
        .then(res => {

            if (!res.status) {
                alert('Data tidak ditemukan');
                return;
            }

            let data = res.data;

            document.getElementById('nama').value = data.nama;
            document.getElementById('jabatan').value = data.jabatan;

            if (data.jenis_kelamin === 'L') {
                document.querySelector('input[value="L"]').checked = true;
            } else {
                document.querySelector('input[value="P"]').checked = true;
            }

            let selectUnit = document.querySelector('select[name="unit_kerja"]');

            for (let i = 0; i < selectUnit.options.length; i++) {
                if (selectUnit.options[i].text.trim() === data.unit_nama?.trim()) {
                    selectUnit.selectedIndex = i;
                    break;
                }
            }

        })
        .catch(() => alert('Error ambil data'));
});


document.getElementById('nomor_identitas').addEventListener('keypress', function(e){
    if (e.key === 'Enter') {
        e.preventDefault();
        document.querySelector('.btn-cari').click();
    }
});
</script>
</body>
</html>