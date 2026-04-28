<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - RSUD Sidoarjo Barat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.dataTables.css" />
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
</head>
<body class="admin-layout-body">

<div class="admin-layout">
    
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                
                <img src="{{ asset('images/logo-sibar.png') }}" alt="Logo">

                <div>
                    <h2>RSUD Sidoarjo Barat</h2>
                    <span>Admin Panel</span>
                </div>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ route('admin.kehadiran.index') }}" class="menu-item">
                    <span>
                        <i class="fa-solid fa-chart-line"></i>
                        Dashboard
                    </span>
                </a>

                <button type="button" class="menu-item menu-dropdown-toggle" id="masterToggle">
                    <span>
                        <i class="fa-solid fa-database"></i>
                        Master
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="menu-dropdown" id="masterMenu">
                    <a href="{{ route('pegawai.index') }}" class="submenu-item">
                        <i class="fa-solid fa-users"></i>
                        Master Pegawai
                    </a>
                    <a href="{{ route('unit.index') }}" class="submenu-item">
                        <i class="fa-solid fa-sitemap"></i>
                        Master Bidang / Bagian / Seksi / Instalasi
                    </a>
                    <a href="{{ route('lokasi.index') }}" class="submenu-item">
                        <i class="fa-solid fa-location-dot"></i>
                        Master Lokasi
                    </a>

                    <a href="#" class="submenu-item">
                        <i class="fa-solid fa-calendar-days"></i>
                        Master Acara
                    </a>
                    
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="menu-item">
                    <span>
                        <i class="fa-solid fa-file-invoice"></i>
                        Laporan
                    </span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="menu-item logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>
        <div id="sidebarOverlay" class="sidebar-overlay"> </div>

    <main class="admin-main">
        <div class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="admin-user">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </div>

        @yield('content')
    </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.1/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.dataTables.js"></script>

<!-- Export -->
<script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.html5.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.print.js"></script>

<!-- Dependency -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    const masterToggle = document.getElementById('masterToggle');
    const masterMenu = document.getElementById('masterMenu');

    // SIDEBAR
    toggle.addEventListener('click', function () {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', function () {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });

    // DROPDOWN
    masterToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        masterMenu.classList.toggle('open');
        this.classList.toggle('active');
    });

    // KLIK LUAR → TUTUP
    document.addEventListener('click', function () {
        masterMenu.classList.remove('open');
        masterToggle.classList.remove('active');
    });
    masterMenu.addEventListener('click', function (e) {
        e.stopPropagation();
    });

});
</script>
@stack('scripts')
</body>
</html>