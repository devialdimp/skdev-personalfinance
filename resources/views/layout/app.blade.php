<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Sistem Keuangan DEVMP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="icon" type="image/png" href="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}">
    <link rel="shortcut icon" href="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}">

    {{-- 1. CSS Libraries --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- 2. AdminLTE CSS --}}
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}">

    <style>
        .notif-dot {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 8px;
            height: 8px;
            background: #dc3545;
            border-radius: 50%;
        }

        @media (max-width: 991.98px) {

            /* Memastikan sidebar memiliki latar belakang solid */
            .app-sidebar {
                background-color: #f8f9fa !important;
                z-index: 1040 !important;
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                display: block !important;
            }

            /* Saat sidebar terbuka di mobile */
            .sidebar-open .app-sidebar {
                transform: translateX(0);
                box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            }

            /* Mencegah konten utama terlihat di bawah sidebar yang terbuka */
            .sidebar-open .app-main {
                filter: blur(2px);
                pointer-events: none;
            }
        }

        /* Memperbaiki posisi teks agar tidak overflow saat sidebar menciut */
        .sidebar-mini.sidebar-collapse .nav-link p {
            display: none;
        }

        /* Ketika Sidebar Terbuka (Aktif) */
        body:not(.sidebar-collapse) .nav-link[data-lte-toggle="sidebar"] {
            background-color: #e2e2e2 !important;
            /* Warna abu-abu saat aktif */
            color: #000 !important;
            border-radius: 2px;
        }

        .nav-link[data-lte-toggle="sidebar"]:hover {
            background-color: #f0f0f0 !important;
            border-radius: 2px;
        }

        /* normal sidebar */
        .brand-link {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ketika sidebar collapse */
        .sidebar-mini.sidebar-collapse .brand-link {
            justify-content: center;
        }

        /* sembunyikan teks saat collapse */
        .sidebar-mini.sidebar-collapse .brand-text {
            display: none;
        }
    </style>
    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini">
    <div class="app-wrapper">

        {{-- NAVBAR --}}
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                            id="sidebar-toggle-btn"> <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="{{ route('dashboard.index') }}" class="nav-link">Dashboard</a>
                    </li>
                    {{-- <li class="nav-item d-none d-md-block">
                        <a href="#" class="nav-link">Kontak</a>
                    </li> --}}
                </ul>

                <ul class="navbar-nav ms-auto align-items-center gap-1">

                    {{-- Date & Time --}}
                    <li class="nav-item d-none d-md-flex align-items-center px-2">
                        <div class="text-end text-muted small lh-sm">
                            <div>
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ now()->translatedFormat('d M Y') }}
                            </div>
                            <div>
                                <i class="bi bi-clock me-1"></i>
                                <span id="liveClock">00:00:00</span>
                            </div>
                        </div>
                    </li>

                    {{-- Divider --}}
                    <li class="nav-item d-none d-md-block">
                        <span class="text-muted">|</span>
                    </li>

                    <li class="nav-item d-none d-md-block">
                        <a class="nav-link px-2" href="#" data-lte-toggle="fullscreen" title="Fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>

                    @php
                        $name = Auth::guard('web')->user()->name ?? 'admin';
                        $inisial = collect(explode(' ', $name))
                            ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                            ->take(2)
                            ->join('');

                        $role = Auth::guard('web')->user()->role ?? '';

                        $roleColors = [
                            'super_admin' => 'bg-danger text-white',
                            'admin' => 'bg-primary text-white',
                        ];

                        $colorClass = $roleColors[$role] ?? 'bg-secondary text-white';
                    @endphp
                    {{-- User --}}
                    <li class="nav-item dropdown">

                        {{-- Trigger --}}
                        <a href="#" class="nav-link d-flex align-items-center px-2" data-bs-toggle="dropdown">
                            <div class="position-relative">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm {{ $colorClass }}"
                                    style="width:32px; height:32px; font-size:14px;">
                                    {{ $inisial }}
                                </div>
                            </div>
                            <i class="bi bi-chevron-down ms-1 d-md-inline text-muted"></i>
                        </a>

                        {{-- Dropdown --}}
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">

                            @php
                                $roleNames = [
                                    'super_admin' => 'Super Admin',
                                    'admin' => 'Admin',
                                ];
                            @endphp

                            {{-- Profile Header --}}
                            <li class="px-4 py-3 text-center border-bottom">
                                <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle {{ $colorClass }} text-white fw-bold shadow"
                                    style="width:60px;height:60px;font-size:24px;">
                                    {{ $inisial }}
                                </div>
                                <h6 class="mb-0 fw-semibold">{{ Auth::user()->name ?? 'GUEST' }}</h6>
                            </li>

                            {{-- Menu --}}
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2"
                                    href="{{ route('profile.index') }}">
                                    <i class="bi bi-person me-2 text-primary"></i>
                                    Akun Saya
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="#">
                                    <i class="bi bi-gear me-2 text-secondary"></i>
                                    Pengaturan
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            {{-- Logout --}}
                            <li>
                                <button id="btnLogout" type="button"
                                    class="dropdown-item d-flex align-items-center py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Keluar
                                </button>

                                <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        {{-- SIDEBAR --}}
        <aside class="app-sidebar bg-body-light shadow" data-bs-theme="light">
            <div class="sidebar-brand border-bottom">
                <a href="{{ route('dashboard.index') }}"
                    class="brand-link text-decoration-none d-flex align-items-center">
                    <img src="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}" alt="Logo"
                        width="40" height="40" class="rounded-circle border border-1 border-dark">
                    <span class="brand-text fw-bold text-dark"
                        style="letter-spacing:1px;font-family:sans-serif;font-size:1rem;">
                        SKDev.
                    </span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-3">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">

                        {{-- MENU: DASHBOARD --}}
                        <li class="nav-item">
                            <a href="{{ route('dashboard.index') }}"
                                class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-grid-1x2-fill"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        {{-- MENU: TRANSAKSI KEUANGAN (Dibuat Single Link karena hanya ada 1 submenu) --}}
                        <li class="nav-header mt-2 text-uppercase fw-semibold"
                            style="font-size: 0.75rem; color: #6c757d;">Aktivitas Keuangan</li>
                        <li class="nav-item">
                            <a href="{{ route('transaksi.index') }}"
                                class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-wallet2"></i>
                                <p>Transaksi Kas</p>
                            </a>
                        </li>

                        {{-- MENU: MASTER HUTANG & PIUTANG (Treeview / Dropdown) --}}
                        <li
                            class="nav-item {{ request()->routeIs('peminjam.*') || request()->routeIs('hutang.*') || request()->routeIs('piutang.*') ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ request()->routeIs('peminjam.*') || request()->routeIs('hutang.*') || request()->routeIs('piutang.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-diagram-3"></i>
                                <p>
                                    Relasi Pinjaman
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('peminjam.index') }}"
                                        class="nav-link {{ request()->routeIs('peminjam.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-people"></i>
                                        <p>Data Peminjam</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('hutang.index') }}"
                                        class="nav-link {{ request()->routeIs('hutang.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-arrow-down-left-circle"></i>
                                        <p>Data Hutang</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('piutang.index') }}"
                                        class="nav-link {{ request()->routeIs('piutang.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-arrow-up-right-circle"></i>
                                        <p>Data Piutang</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- MENU: MONITORING & LAPORAN (Dibuat Single Link) --}}
                        <li class="nav-header mt-2 text-uppercase fw-semibold"
                            style="font-size: 0.75rem; color: #6c757d;">Analisis & Rekap</li>
                        <li class="nav-item">
                            <a href="{{ route('monlap.index') }}"
                                class="nav-link {{ request()->routeIs('monlap.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-bar-chart-line"></i>
                                <p>Monitoring Laporan</p>
                            </a>
                        </li>

                        {{-- MENU: PENGATURAN (Hanya untuk Admin/Super Admin) --}}
                        <li class="nav-header mt-2 text-uppercase fw-semibold"
                            style="font-size: 0.75rem; color: #6c757d;">Sistem</li>
                        <li class="nav-item">
                            <a href="{{ route('profile.index') }}"
                                class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-person-gear"></i>
                                <p>Akun Saya</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="app-main">
            <div class="app-content-header">
            </div>
            <div class="app-content">
                @yield('content')

                {{-- Toaster Notifikasi --}}
                @if (session('success'))
                    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
                        <div id="toastSuccess" class="toast align-items-center text-bg-success border-0 shadow"
                            role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="d-flex">
                                <div class="toast-body">
                                    {{ session('success') }}
                                </div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                    data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
                        <div id="toastError" class="toast align-items-center text-bg-danger border-0 shadow"
                            role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="d-flex">
                                <div class="toast-body">
                                    {{ session('error') }}
                                </div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                    data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </main>

        {{-- FOOTER --}}
        <footer class="app-footer border-top small text-muted py-2">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <span>
                    © {{ date('Y') }} <strong>Sistem Keuangan DevMp (SKDev).</strong>
                </span>
                <span>
                    Developed by <strong>DEVMP Solutions.</strong>
                </span>
            </div>
        </footer>
    </div>

    {{-- Overlay Loading --}}
    <div id="loadingOverlay"
        style="display:none;
        position:fixed;
        inset:0;
        background:rgba(255,255,255,0.8);
        z-index:1055;
        align-items:center;
        justify-content:center;">
        <div class="text-center">
            <div class="spinner-border text-primary" role="status"></div>
            <div class="mt-2 fw-medium">Memuat halaman...</div>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>

    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
    <script>
        // --- Jam digital ---
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const clockElement = document.getElementById("liveClock");
            if (clockElement) {
                clockElement.textContent = `${h}:${m}:${s}`;
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        // --- Sidebar Scrollbar Logic ---
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };

        document.addEventListener('DOMContentLoaded', function() {

            const body = document.body;
            const btnToggle = document.querySelector('[data-lte-toggle="sidebar"]');

            // 1. Cek status sidebar yang tersimpan di Local Storage saat halaman dimuat
            const sidebarStatus = localStorage.getItem('sidebar-locked');

            if (window.innerWidth >= 992) { // Hanya berlaku untuk mode Desktop
                if (sidebarStatus === 'true') {
                    // Jika sebelumnya diklik (aktif), maka biarkan terbuka lebar
                    body.classList.remove('sidebar-collapse');
                } else {
                    // Default: Sidebar tersembunyi/menciut (hanya icon)
                    body.classList.add('sidebar-collapse');
                }
            }

            // 2. Logika ketika tombol Hamburger diklik
            if (btnToggle) {
                btnToggle.addEventListener('click', function(e) {
                    // Beri sedikit delay agar tidak bentrok dengan script internal AdminLTE
                    setTimeout(() => {
                        if (window.innerWidth >= 992) {
                            const isCollapsed = body.classList.contains('sidebar-collapse');

                            if (isCollapsed) {
                                // Jika sekarang menciut, berarti user ingin menyembunyikannya
                                localStorage.setItem('sidebar-locked', 'false');
                            } else {
                                // Jika sekarang terbuka lebar, berarti user ingin menguncinya
                                localStorage.setItem('sidebar-locked', 'true');
                            }
                        }
                    }, 100);
                });
            }

            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }

            const sidebarLinks = document.querySelectorAll('.sidebar-wrapper .nav-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        const body = document.querySelector('body');
                        if (body.classList.contains('sidebar-open')) {
                            document.querySelector('[data-lte-toggle="sidebar"]').click();
                        }
                    }
                });
            });

            document.addEventListener('click', function(event) {
                const body = document.body;
                const sidebar = document.querySelector('.app-sidebar');
                const hamburger = document.querySelector('[data-lte-toggle="sidebar"]');

                if (window.innerWidth < 992 && body.classList.contains('sidebar-open')) {
                    if (!sidebar.contains(event.target) && !hamburger.contains(event.target)) {
                        body.classList.remove('sidebar-open');
                        body.classList.add('sidebar-closed');
                    }
                }
            });

            // --- Logout Logic ---
            const btnLogout = document.getElementById('btnLogout');
            if (btnLogout) {
                btnLogout.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Keluar',
                        text: "Apakah Anda yakin ingin keluar?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, keluar',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('logoutForm').submit();
                        }
                    })
                });
            }

            // --- Global Delete Konfirmasi (SweetAlert) ---
            document.querySelectorAll('.form-delete').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const name = form.dataset.name ?? 'data ini';
                    const title = form.dataset.title ?? 'Konfirmasi Hapus';
                    const text = form.dataset.text ?? 'Yakin ingin menghapus data ini?';

                    Swal.fire({
                        title: title,
                        html: `${text}<br><strong>${name}</strong>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // --- Toast Triggers ---
            var toastSuccessEl = document.getElementById('toastSuccess');
            if (toastSuccessEl) {
                new bootstrap.Toast(toastSuccessEl, {
                    delay: 3000
                }).show();
            }

            var toastErrorEl = document.getElementById('toastError');
            if (toastErrorEl) {
                new bootstrap.Toast(toastErrorEl, {
                    delay: 3000
                }).show();
            }
        });

        // -- Overlay Loading --
        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function showLoading() {
            const overlay = document.getElementById('loadingOverlay');
            if (!overlay.style.display || overlay.style.display === 'none') {
                overlay.style.display = 'flex';
            }
        }
    </script>

    @stack('scripts')
</body>

</html>
