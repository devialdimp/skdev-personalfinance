@extends('layout.app')

@section('content')
    {{-- CDN SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="container py-4" style="max-width: 800px;">

        <div class="d-flex align-items-center mb-4">
            <i class="bi bi-shield-check text-success fs-3 me-3"></i>
            <div>
                <h4 class="fw-bold mb-0 text-dark">Pengaturan Keamanan & Akun</h4>
                <p class="text-muted small mb-0">Kelola informasi profil dan kredensial keamanan Anda.</p>
            </div>
        </div>

        {{-- SUCCESS ALERT --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ERROR ALERT --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ $errors->first() }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            {{-- ================== DATA AKUN ================== --}}
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h6 class="fw-bold text-primary mb-0">
                            <i class="bi bi-person-lines-fill me-2"></i>Informasi Pribadi
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        {{-- Tambahkan onsubmit untuk trigger fungsi konfirmasi --}}
                        <form action="{{ route('profile.update', $user->id) }}" method="POST" id="formProfile"
                            onsubmit="confirmSubmit(event, 'formProfile', 'Simpan Perubahan?', 'Pastikan data profil Anda sudah benar sebelum menyimpan.')">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-semibold text-muted mb-1">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Masukkan nama lengkap" value="{{ old('name', $user->name) }}" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-semibold text-muted mb-1">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">@</span>
                                        <input type="text" name="username" class="form-control" placeholder="Username"
                                            value="{{ old('username', $user->username) }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Nomor HP</label>
                                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx"
                                        value="{{ old('no_hp', $user->no_hp) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Email Terdaftar</label>
                                    <input type="email" name="email" class="form-control" placeholder="email@domain.com"
                                        value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>

                            <hr class="my-4 text-muted">

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4 fw-medium" id="btnSaveProfile">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ================== UBAH PASSWORD ================== --}}
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 rounded-3 border-top border-warning border-3">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-lock-fill text-warning me-2"></i>Keamanan Password
                        </h6>
                    </div>
                    <div class="card-body p-4">

                        {{-- STEP 1: VERIFY PASSWORD --}}
                        @if (!session('verified'))
                            <p class="text-muted small mb-3">Untuk alasan keamanan, verifikasi password lama Anda sebelum
                                mengubah password.</p>

                            {{-- Form verifikasi tidak perlu SweetAlert, cukup animasi loading --}}
                            <form action="{{ route('profile.verifyPassword') }}" method="POST" id="formVerify"
                                onsubmit="showLoadingOnly(event, 'btnVerify', 'Memverifikasi...')">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Password Saat Ini</label>
                                    <input type="password" name="current_password" class="form-control"
                                        placeholder="••••••••" required>
                                </div>

                                @if (session('error_password'))
                                    <div class="text-danger small mb-3 bg-danger bg-opacity-10 p-2 rounded">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ session('error_password') }}
                                    </div>
                                @endif

                                <button type="submit" class="btn btn-warning w-100 fw-bold text-dark" id="btnVerify">
                                    <i class="bi bi-shield-lock me-1"></i> Verifikasi Identitas
                                </button>
                            </form>
                        @else
                            {{-- STEP 2: INPUT PASSWORD BARU --}}
                            <div class="alert alert-success small py-2 d-flex align-items-center">
                                <i class="bi bi-check-circle-fill me-2"></i> Identitas terverifikasi.
                            </div>

                            {{-- Tambahkan onsubmit untuk trigger fungsi konfirmasi --}}
                            <form action="{{ route('profile.update', $user->id) }}" method="POST" id="formUpdatePassword"
                                onsubmit="confirmSubmit(event, 'formUpdatePassword', 'Update Password?', 'Anda akan menggunakan password baru ini untuk login selanjutnya.')">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="change_password" value="1">

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Password Baru</label>
                                    <input type="password" name="new_password" class="form-control"
                                        placeholder="Minimal 8 karakter" required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-semibold text-muted mb-1">Konfirmasi Password
                                        Baru</label>
                                    <input type="password" name="new_password_confirmation" class="form-control"
                                        placeholder="Ulangi password baru" required>
                                </div>

                                <button type="submit" class="btn btn-dark w-100 fw-bold" id="btnUpdatePass">
                                    Update Password
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT UNTUK SWEETALERT & EFEK LOADING --}}
    <script>
        // Fungsi untuk form yang butuh konfirmasi SweetAlert (Simpan Profil & Update Password)
        function confirmSubmit(event, formId, title, text) {
            event.preventDefault(); // Hentikan proses submit otomatis
            const form = document.getElementById(formId);

            // Cek apakah inputan wajib sudah diisi semua (HTML5 Validation)
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Tampilkan SweetAlert
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd', // Warna primary Bootstrap
                cancelButtonColor: '#6c757d', // Warna secondary Bootstrap
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                reverseButtons: true // Membalik posisi tombol batal dan ya agar lebih aman
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika dikonfirmasi, cari tombol submit di dalam form tersebut
                    const btn = form.querySelector('button[type="submit"]');

                    // Ubah tombol jadi loading agar tidak bisa di-klik 2 kali
                    btn.disabled = true;
                    btn.innerHTML =
                        `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...`;

                    // Submit form secara manual
                    form.submit();
                }
            });
        }

        // Fungsi khusus untuk form verifikasi password lama (langsung loading tanpa SweetAlert)
        function showLoadingOnly(event, buttonId, loadingText) {
            const form = event.target;

            if (form.checkValidity()) {
                const btn = document.getElementById(buttonId);
                // Ubah tampilan tombol saat disubmit
                setTimeout(() => {
                    btn.disabled = true;
                    btn.innerHTML =
                        `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> ${loadingText}`;
                }, 10);
            }
        }
    </script>
@endsection
