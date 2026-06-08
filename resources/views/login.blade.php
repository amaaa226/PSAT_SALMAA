<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN & REGISTRASI CALON MABA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f4ff, #efe7ff, #fdfbff);
            min-height: 100vh;
        }

        .card-login {
            border: none;
            border-radius: 28px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 15px 40px rgba(159, 134, 255, .15);
            overflow: hidden;
        }

        .card-login::before {
            content: "";
            display: block;
            height: 8px;
            background: linear-gradient(90deg, #c8b6ff, #b8a0ff, #9f86ff);
        }

        h4 {
            color: #6f42c1;
            font-weight: 700;
        }

        .text-muted {
            color: #9c8bc9 !important;
        }

        .form-label {
            color: #7b61b8 !important;
            font-size: .85rem;
        }

        .form-control {
            border: 1px solid #e5dbff;
            border-radius: 14px;
            padding: 12px 14px;
            background: #faf8ff;
        }

        .form-control:focus {
            background: #fff;
            border-color: #b197fc;
            box-shadow: 0 0 0 .2rem rgba(177, 151, 252, .25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #c8b6ff, #b8a0ff, #9f86ff) !important;
            border: none !important;
            border-radius: 14px !important;
            font-weight: 600;
            transition: .3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #b197fc, #9f86ff, #8c6cff) !important;
        }

        .alert-danger {
            border: none;
            border-radius: 14px;
            background: #fff0f5;
        }

        .alert-success {
            border: none;
            border-radius: 14px;
            background: #f3ebff;
            color: #6f42c1;
        }

        a {
            color: #8f6bff !important;
            text-decoration: none;
        }

        a:hover {
            color: #6f42c1 !important;
        }

        .card-login .text-center {
            position: relative;
        }

        .card-login .text-center::before {
            content: "🎓";
            display: block;
            font-size: 42px;
            margin-bottom: 12px;
        }
    </style>
</head>

<body class="d-flex align-items-center py-5">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">

                <div class="card card-login p-4 bg-white">

                    <div id="login-section">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-dark">Login</h4>
                            <p class="text-muted small">Silakan masuk untuk mengisi formulir pendaftaran</p>
                        </div>

                        @if (session('loginError'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('loginError') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('login.proses') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label rmchair for="login_nama" class="form-label small fw-bold text-secondary">Nama
                                    Lengkap</label>
                                <input type="text" name="nama" id="login_nama"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Nama lengkap Anda" value="{{ old('name') }}" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nik" class="form-label small fw-bold text-secondary">NIK</label>
                                <input type="text" name="nik" id="nik"
                                    class="form-control @error('nik') is-invalid @enderror"
                                    placeholder="Masukkan NIK Anda" value="{{ old('nik') }}" required>
                                @error('nik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="login_email" class="form-label small fw-bold text-secondary">Email</label>
                                <input type="email" name="email" id="login_email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="contoh@email.com" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small fw-bold text-secondary">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="••••••••"
                                    required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary fw-bold py-2 rounded-3"
                                    style="background-color: #764ba2; border: none;">
                                    Masuk
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <p class="small text-muted">Belum punya akun? <a href="#" id="btn-ke-register"
                                    class="text-decoration-none fw-bold" style="color: #764ba2;">Daftar di sini</a></p>
                        </div>
                    </div>


                    <div id="register-section" class="d-none">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-dark">Registrasi</h4>
                            <p class="text-muted small">Silakan isi data untuk membuat akun baru</p>
                        </div>

                        @if (session('registerSuccess'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('registerSuccess') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="reg_nama" class="form-label small fw-bold text-secondary">Nama
                                    Lengkap</label>
                                <input type="text" name="nama" id="reg_nama" class="form-control"
                                    placeholder="Nama sesuai ijazah" value="{{ old('name') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="reg_nik" class="form-label small fw-bold text-secondary">NIK</label>
                                <input type="text" name="nik" id="reg_nik" class="form-control"
                                    placeholder="Masukkan 16 digit NIK" value="{{ old('nik') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="reg_email" class="form-label small fw-bold text-secondary">Email</label>
                                <input type="email" name="email" id="reg_email" class="form-control"
                                    placeholder="contoh@email.com" value="{{ old('email') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="reg_password"
                                    class="form-label small fw-bold text-secondary">Password</label>
                                <input type="password" name="password" id="reg_password" class="form-control"
                                    placeholder="••••••••" required>
                            </div>

                            <div class="mb-4">
                                <label for="reg_password_confirmation"
                                    class="form-label small fw-bold text-secondary">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="reg_password_confirmation"
                                    class="form-control" placeholder="••••••••" required>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary fw-bold py-2 rounded-3"
                                    style="background-color: #764ba2; border: none;">
                                    Daftar Sekarang
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <p class="small text-muted">Sudah punya akun? <a href="#" id="btn-ke-login"
                                    class="text-decoration-none fw-bold" style="color: #764ba2;">Masuk di sini</a></p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const loginSection = document.getElementById('login-section');
        const registerSection = document.getElementById('register-section');
        const btnKeRegister = document.getElementById('btn-ke-register');
        const btnKeLogin = document.getElementById('btn-ke-login');

        btnKeRegister.addEventListener('click', function(e) {
            e.preventDefault();
            loginSection.classList.add('d-none');
            registerSection.classList.remove('d-none');
        });

        btnKeLogin.addEventListener('click', function(e) {
            e.preventDefault();
            registerSection.classList.add('d-none');
            loginSection.classList.remove('d-none');
        });
    </script>
</body>

</html>
