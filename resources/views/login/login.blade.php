<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SKDev</title>
    {{-- Menggunakan Bootstrap 5 via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f4f7ff 0%, #e0e8ff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border: none;
            border-radius: 1.2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center px-3">
        <div class="card login-card">
            <div class="login-header">
                <i class="fas fa-wallet fa-3x mb-3 shadow-sm rounded-circle p-3"
                    style="background: rgba(255,255,255,0.2);"></i>
                <h3 class="fw-bold mb-1" style="letter-spacing: 1px;">SKDev</h3>
                <p class="small mb-0 text-white-50">Sistem Keuangan DevMp</p>
            </div>

            <div class="card-body p-4 pb-5">
                <h5 class="fw-bold text-dark mb-4 text-center">Silakan Login</h5>

                {{-- Menampilkan pesan error jika login gagal --}}
                @if ($errors->any())
                    <div class="alert alert-danger py-2 small border-0 shadow-sm rounded-3">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Email / Username / No HP</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-secondary-subtle">
                                <i class="fas fa-user text-muted"></i>
                            </span>
                            <input type="text" name="login" class="form-control bg-light border-secondary-subtle"
                                value="{{ old('login') }}" required autofocus
                                placeholder="admin@admin.com / username / 081234567890">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-secondary-subtle"><i
                                    class="fas fa-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-secondary-subtle"
                                required placeholder="••••••••">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm mb-3">Login to
                        Dashboard</button>

                    <a href="{{ url('/') }}"
                        class="btn btn-light border-secondary-subtle w-100 fw-medium small text-muted">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Welcome
                    </a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
