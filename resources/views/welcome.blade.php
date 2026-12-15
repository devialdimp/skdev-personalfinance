<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Keuangan DevMP (SKDev).</title>

    <link rel="icon" type="image/png" href="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}">
    <link rel="shortcut icon" href="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}">

    {{-- Bootstrap 5 & FontAwesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-glow: #0d6efd;
            --secondary-glow: #0dcaf0;
        }

        /* KUNCI LAYAR (Desktop) */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        @media (max-width: 768px) {
            body {
                height: auto;
                min-height: 100vh;
                overflow-y: auto;
            }

            .hero-section {
                padding-top: 3rem !important;
                padding-bottom: 3rem !important;
            }

            .floating-badge {
                display: none !important;
            }

            .brand-text-full {
                display: none;
            }

            .brand-text-short {
                display: inline;
            }
        }

        /* Default */
        .brand-text-full {
            display: inline;
        }

        .brand-text-short {
            display: none;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .brand-text-full {
                display: none;
            }

            .brand-text-short {
                display: inline;
            }
        }

        /* Background Animasi */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            animation: float 10s infinite ease-in-out alternate;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: rgba(13, 110, 253, 0.12);
            top: -100px;
            left: -100px;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: rgba(13, 202, 240, 0.12);
            bottom: -50px;
            right: -50px;
            animation-delay: -5s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) scale(1);
            }

            100% {
                transform: translateY(20px) scale(1.05);
            }
        }

        .bg-grid {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                linear-gradient(to right, rgba(0, 0, 0, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 0, 0, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: -2;
        }

        /* Navbar Transparan - Z-INDEX DINAIKKAN AGAR DROPDOWN BISA DIKLIK */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            z-index: 1050;
            /* Pastikan selalu paling atas */
        }

        /* Dropdown User Styling */
        .dropdown-menu-user {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 1rem;
            padding: 0.5rem;
            min-width: 220px;
            margin-top: 10px !important;
            z-index: 1060;
            /* Pastikan dropdown di atas segalanya */
        }

        .dropdown-item-custom {
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            /* Memastikan kursor pointer muncul */
        }

        .dropdown-item-custom:hover {
            background-color: #f8f9fa;
            color: var(--primary-glow);
        }

        /* Hilangkan margin bawaan form di dalam dropdown */
        .form-logout {
            margin: 0;
            padding: 0;
        }

        /* Teks & Tombol */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary-glow), var(--secondary-glow));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Z-INDEX DITURUNKAN AGAR TIDAK MENUTUPI NAVBAR DROPDOWN */
        .hero-section {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            z-index: 1;
            padding: 0 1rem;
        }

        .btn-glow {
            box-shadow: 0 8px 15px -5px rgba(13, 110, 253, 0.4);
            transition: all 0.3s ease;
        }

        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -5px rgba(13, 110, 253, 0.5);
        }

        /* Modal Login Styling */
        .modal-backdrop.show {
            opacity: 0.5;
            backdrop-filter: blur(4px);
            z-index: 1040;
        }

        .modal {
            z-index: 1055;
        }

        .modal-content {
            border: none;
            border-radius: 1.2rem;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .modal-header-custom {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            padding: 2rem 1.5rem;
            text-align: center;
            color: white;
            position: relative;
        }

        .modal-header-custom::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            right: 0;
            height: 30px;
            background: white;
            border-radius: 50% 50% 0 0;
        }

        .btn-close-white {
            position: absolute;
            top: 1rem;
            right: 1rem;
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.8;
            z-index: 10;
        }

        .input-group-text {
            background-color: #f8fafc;
            border-right: none;
        }

        .form-control.login-input {
            border-left: none;
            background-color: #f8fafc;
        }

        .form-control.login-input:focus {
            background-color: #fff;
            box-shadow: none;
            border-color: var(--primary-glow);
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--primary-glow);
            background-color: #fff;
        }

        .floating-badge {
            position: absolute;
            animation: floatUpDown 6s ease-in-out infinite;
        }

        @keyframes floatUpDown {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .badge-pro {
            font-size: 0.72rem;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            transition: all .3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        /* Glow halus */
        .badge-pro:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.25);
        }

        /* Shimmer Effect */
        .badge-pro::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg,
                    transparent,
                    rgba(255, 255, 255, 0.8),
                    transparent);
            transform: skewX(-20deg);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% {
                left: -120%;
            }

            100% {
                left: 140%;
            }
        }
    </style>
</head>

<body>

    <div class="bg-grid"></div>
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand navbar-light shadow-sm py-2 navbar-glass">
        <div class="container">
            <a class="navbar-brand fw-bold fs-5 d-flex align-items-center gap-2" href="#">
                <img src="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}" alt="DevMp Logo" width="35"
                    height="35" class="rounded-circle shadow-sm border border-1 border-dark bg-white">
                <span class="text-dark brand-text-full" style="letter-spacing:-0.5px; font-size:1rem;">
                    Sistem Keuangan DevMP
                </span>

                <span class="text-dark brand-text-short" style="letter-spacing:-0.5px; font-size:0.95rem;">
                    SKDev
                </span>
            </a>

            <div class="ms-auto d-flex align-items-center">
                @auth
                    {{-- DROPDOWN MENU USER --}}
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                            id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 38px; height: 38px; font-weight: bold;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="d-none d-sm-block ms-2 text-dark fw-semibold" style="font-size: 0.9rem;">
                                Hai, {{ explode(' ', Auth::user()->name)[0] }}
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-user" aria-labelledby="userDropdown">
                            <li class="px-3 py-2 border-bottom mb-2">
                                <span class="d-block fw-bold text-dark"
                                    style="font-size: 0.85rem;">{{ Auth::user()->name }}</span>
                                <span class="d-block text-muted"
                                    style="font-size: 0.75rem;">{{ Auth::user()->email }}</span>
                            </li>
                            <li>
                                {{-- Link langsung ke Dashboard --}}
                                <a class="dropdown-item dropdown-item-custom d-flex align-items-center"
                                    href="{{ route('dashboard.index') }}">
                                    <i class="fas fa-columns me-2 text-primary opacity-75" style="width: 16px;"></i>
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-2">
                            </li>
                            <li>
                                {{-- Form Logout yang diperbaiki --}}
                                <form id="form-logout" action="{{ route('logout') }}" method="POST"
                                    class="form-logout m-0 p-0">
                                    @csrf
                                    <button type="button" onclick="confirmLogout()"
                                        class="dropdown-item dropdown-item-custom text-danger d-flex align-items-center w-100 bg-transparent border-0">
                                        <i class="fas fa-sign-out-alt me-2 opacity-75" style="width: 16px;"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <button type="button"
                        class="btn btn-sm btn-primary rounded-pill px-3 py-2 shadow-sm fw-semibold btn-glow"
                        data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="fas fa-sign-in-alt me-1"></i> Masuk
                    </button>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section class="hero-section">
        <div class="container position-relative">

            <div class="d-none d-lg-block floating-badge" style="top: 15%; left: 0;">
                <div class="bg-white p-2 px-3 rounded-4 shadow-sm border d-flex align-items-center gap-2">
                    <div class="bg-success bg-opacity-10 p-1 px-2 rounded-circle text-success"><i
                            class="fas fa-arrow-up" style="font-size: 0.8rem;"></i></div>
                    <div class="text-start">
                        <p class="mb-0 text-muted" style="font-size: 0.65rem;">Pemasukan Hari Ini</p>
                        <span class="mb-0 fw-bold text-dark" style="font-size: 0.85rem;">+ Rp. 50Jt</span>
                    </div>
                </div>
            </div>

            <div class="d-none d-lg-block floating-badge" style="bottom: 15%; right: 0; animation-delay: -3s;">
                <div class="bg-white p-2 px-3 rounded-4 shadow-sm border d-flex align-items-center gap-2">
                    <div class="bg-warning bg-opacity-10 p-1 px-2 rounded-circle text-warning"><i
                            class="fas fa-file-invoice" style="font-size: 0.8rem;"></i></div>
                    <div class="text-start">
                        <p class="mb-0 text-muted" style="font-size: 0.65rem;">Total Hutang</p>
                        <span class="mb-0 fw-bold text-dark" style="font-size: 0.85rem;">Rp. 0 (Tidak Ada Hutang!)</span>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7 text-center">

                    <span
                        class="badge badge-pro bg-white text-primary border border-primary-subtle rounded-pill px-3 py-1 mb-3 shadow-sm fw-semibold">
                        <i class="fas fa-star text-warning me-1"></i> SKDEV PRO VERSION 1.3
                    </span>

                    <h1 class="display-5 fw-extrabold text-dark mb-3"
                        style="font-weight: 800; line-height: 1.2; letter-spacing: -1px;">
                        Kelola Arus Kas Anda dengan <br>
                        <span class="text-gradient">Sistem yang Cerdas</span>
                    </h1>

                    <p class="text-secondary mb-4 mx-auto"
                        style="font-size: 0.95rem; line-height: 1.6; max-width: 600px;">
                        Platform monitoring keuangan terpadu. Catat setiap transaksi, kelola hutang piutang, dan
                        hasilkan laporan otomatis hanya dalam hitungan detik.
                    </p>

                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                        @auth
                            <a href="{{ route('dashboard.index') }}"
                                class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-bold btn-glow">
                                Buka Dashboard <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        @else
                            <button type="button"
                                class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-bold btn-glow"
                                data-bs-toggle="modal" data-bs-target="#loginModal">
                                Masuk ke Aplikasi <i class="fas fa-lock ms-1"></i>
                            </button>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL LOGIN --}}
    @guest
        <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">

                    <div class="modal-header-custom pb-4">
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>

                        <div class="mb-2 d-inline-block p-1 rounded-circle">
                            <img src="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}" alt="Logo"
                                width="60" height="60" class="rounded-circle shadow">
                        </div>

                        <h6 class="fw-bold mb-1" style="letter-spacing: 0.5px; ">Sistem Keuangan DevMp</h6>
                        <h6 class="fw-bold mb-1" style="letter-spacing: 0.5px;">(SKDev)</h6>
                        <p class="mb-0 text-white-50" style="font-size: 0.8rem;">Sistem Autentikasi SKDev</p>
                    </div>

                    <div class="modal-body px-4 pt-0 pb-4">

                        @if ($errors->any())
                            <div
                                class="alert alert-danger py-2 px-3 small border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mt-3 mb-0">
                                <i class="fas fa-exclamation-circle fs-6"></i>
                                <span class="fw-medium" style="font-size: 0.8rem;">{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <form action="{{ route('login.process') }}" method="POST" class="mt-3">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label text-secondary fw-bold text-uppercase mb-1"
                                    style="font-size: 0.7rem; letter-spacing: 1px;">Username / Email / No HP</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text px-3 border-secondary-subtle"><i
                                            class="fas fa-user text-muted" style="font-size: 0.85rem;"></i></span>
                                    <input type="text" name="login"
                                        class="form-control login-input border-secondary-subtle"
                                        style="font-size: 0.9rem;" value="{{ old('login') }}" required
                                        placeholder="Ketik Disini.." autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-secondary fw-bold text-uppercase mb-1"
                                    style="font-size: 0.7rem; letter-spacing: 1px;">Password</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text px-3 border-secondary-subtle"><i
                                            class="fas fa-lock text-muted" style="font-size: 0.85rem;"></i></span>
                                    <input type="password" name="password"
                                        class="form-control login-input border-secondary-subtle"
                                        style="font-size: 0.9rem;" required placeholder="••••••••">
                                </div>
                            </div>

                            <button type="submit"
                                class="btn btn-primary w-100 fw-bold py-2 shadow-sm rounded-pill btn-glow">
                                Otorisasi Masuk <i class="fas fa-shield-alt ms-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    {{-- Footer --}}
    <footer class="py-3 text-center text-secondary"
        style="border-top: 1px solid rgba(0,0,0,0.05); position: relative; z-index: 5;">
        <div class="container fw-medium" style="font-size: 0.8rem;">
            &copy; {{ date('Y') }} <span class="text-dark fw-bold">SKDev</span>. Developed by <span
                class="text-primary">DEVMP Solutions</span>.
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Auto Open Login Modal jika Error --}}
    @guest
        @if ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                    loginModal.show();
                });
            </script>
        @endif
    @endguest

    {{-- Konfirmasi Logout --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('login') === '1') {

                let timerInterval;

                Swal.fire({
                    icon: 'warning',
                    title: 'Akses Dibatasi',
                    html: 'Silakan login terlebih dahulu<br><br>Masuk dalam <b>3</b> detik...',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        const b = Swal.getHtmlContainer().querySelector('b');

                        let timeLeft = 3;

                        timerInterval = setInterval(() => {
                            timeLeft--;
                            if (timeLeft >= 0) {
                                b.textContent = timeLeft;
                            }
                        }, 1000);
                    },
                    willClose: () => {
                        clearInterval(timerInterval);
                    }
                }).then(() => {
                    // 🔥 Setelah countdown selesai → buka modal login
                    const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                    loginModal.show();
                });

                // Hapus parameter URL
                window.history.replaceState({}, document.title, "/");
            }
        });

        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: "Apakah Anda yakin ingin keluar dari sistem?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#f8f9fa',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: '<span class="text-dark">Batal</span>',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0',
                    confirmButton: 'btn btn-primary rounded-pill px-4',
                    cancelButton: 'btn btn-light border rounded-pill px-4'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-logout').submit();
                }
            });
        }
    </script>
</body>

</html>
