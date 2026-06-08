<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Calon Maba</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .navbar-custom {
            background: linear-gradient(135deg, #d9c7ff, #cdb8ff, #c3abff);
        }

        .brand-title {
            color: #ffffff !important;
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark navbar-custom shadow-sm mb-4 py-3">
        <div class="container">
            <span class="navbar-brand brand-title">
                DASHBOARD CALON MABA
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <!-- AREA NOTIFIKASI (ALERT) -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- FORM PENDAFTARAN -->
                <div class="card card-form p-4 p-md-5 bg-white mb-4">
                    <h3 class="fw-bold text-dark mb-1">Formulir Pendaftaran Mahasiswa Baru</h3>
                    <p class="text-muted small">Lengkapi data diri Anda di bawah ini.</p>
                    <hr>
                    <form action="{{ route('pendaftaran.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">NIK</label>
                                <input type="text" name="nik" class="form-control bg-light"
                                    value="{{ Auth::user()->nik }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control"
                                    value="{{ Auth::user()->nama ?? old('nama_lengkap') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="{{ Auth::user()->tempat_lahir ?? old('tempat_lahir') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ Auth::user()->tanggal_lahir ?? old('tanggal_lahir') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="" {{ empty(Auth::user()->jenis_kelamin) ? 'selected' : '' }}
                                        disabled>-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki"
                                        {{ (Auth::user()->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="Perempuan"
                                        {{ (Auth::user()->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Agama</label>
                                <select name="agama" class="form-select" required>
                                    <option value="" {{ empty(Auth::user()->agama) ? 'selected' : '' }} disabled>
                                        -- Pilih Agama --</option>
                                    <option value="Islam"
                                        {{ (Auth::user()->agama ?? '') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen Protestan"
                                        {{ (Auth::user()->agama ?? '') == 'Kristen Protestan' ? 'selected' : '' }}>
                                        Kristen Protestan</option>
                                    <option value="Kristen Katolik"
                                        {{ (Auth::user()->agama ?? '') == 'Kristen Katolik' ? 'selected' : '' }}>
                                        Kristen Katolik</option>
                                    <option value="Hindu"
                                        {{ (Auth::user()->agama ?? '') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha"
                                        {{ (Auth::user()->agama ?? '') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Khonghucu"
                                        {{ (Auth::user()->agama ?? '') == 'Khonghucu' ? 'selected' : '' }}>Khonghucu
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">No. HP / WhatsApp</label>
                                <input type="tel" name="no_hp" class="form-control"
                                    value="{{ Auth::user()->no_hp ?? old('no_hp') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Lulusan Tahun</label>
                                <input type="number" name="lulusan_tahun" class="form-control"
                                    value="{{ Auth::user()->lulusan_tahun ?? old('lulusan_tahun') }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ Auth::user()->alamat ?? old('alamat') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-5">Simpan Data</button>
                        </div>
                    </form>
                </div>

                <!-- FORM UPLOAD PEMBAYARAN -->
                <div class="card card-form p-4 bg-white shadow-sm">
                    <h4 class="fw-bold mb-3">Upload Bukti Pembayaran</h4>
                    <div class="alert alert-warning">
                        Total Biaya yang harus dibayar: <strong>Rp
                            {{ number_format(Auth::user()->biaya_jurusan ?? 5, 6, ',', '.') }}</strong>
                    </div>

                    <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="calon_mahasiswa_id" value="{{ Auth::id() }}">
                        <input type="hidden" name="nama_lengkap" value="{{ Auth::user()->nama }}">
                        <input type="hidden" name="fakultas_id" value="{{ Auth::user()->fakultas_id }}">
                        <input type="hidden" name="nama_fakultas" value="{{ Auth::user()->nama_fakultas }}">
                        <input type="hidden" name="program_studi_id" value="{{ Auth::user()->program_studi_id }}">
                        <input type="hidden" name="nama_programstudi"
                            value="{{ Auth::user()->nama_programstudi }}">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih File Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" required>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-5">
                                <i class="fas fa-upload me-2"></i> Unggah Bukti
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
