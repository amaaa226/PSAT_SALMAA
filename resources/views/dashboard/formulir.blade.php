<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD CALON MABA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f4ff, #efe7ff, #fdfbff);
            min-height: 100vh;
        }

        .card-form {
            border: none;
            border-radius: 24px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 15px 40px rgba(159, 134, 255, .10);
            overflow: hidden;
        }

        .card-form::before {
            content: "";
            display: block;
            height: 6px;
            background: linear-gradient(90deg, #c8b6ff, #b8a0ff, #9f86ff);
        }

        h3,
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

        .form-control,
        .form-select {
            border: 1px solid #e5dbff;
            border-radius: 14px;
            padding: 12px 14px;
            background: #faf8ff;
        }

        .form-control:focus,
        .form-select:focus {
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

        .btn-success {
            background: linear-gradient(135deg, #72efdd, #64dfdf, #4ea8de) !important;
            border: none !important;
            border-radius: 14px !important;
            font-weight: 600;
            transition: .3s;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #56cfe1, #48cae4, #00b4d8) !important;
        }

        .alert-danger {
            border: none;
            border-radius: 14px;
            background: #fff0f5;
            color: #dc3545;
        }

        .alert-success {
            border: none;
            border-radius: 14px;
            background: #f3ebff;
            color: #6f42c1;
        }

        .alert-warning {
            border: none;
            border-radius: 14px;
            background: #fff9db;
            color: #f59f00;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #c8b6ff, #b8a0ff, #9f86ff);
        }

        .brand-title {
            color: #ffffff !important;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: .8px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark navbar-custom shadow-sm mb-4 py-3">
        <div class="container">
            <span class="navbar-brand brand-title">
                <i class="fas fa-graduation-cap me-2"></i> DASHBOARD CALON MABA
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light btn-sm text-danger border-0 rounded-3 px-3 fw-bold"><i
                        class="fas fa-sign-out-alt me-1"></i> Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li><i class="fas fa-exclamation-circle me-2"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card card-form p-4 p-md-5 bg-white mb-5">
                    <h3 class="fw-bold text-dark mb-1">Formulir Pendaftaran Mahasiswa Baru</h3>
                    <p class="text-muted small">Lengkapi data diri Anda di bawah ini dengan benar.</p>
                    <hr class="mb-4" style="color: #e5dbff;">

                    <form action="{{ route('pendaftaran.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NIK</label>
                                <input type="text" name="nik" class="form-control bg-light text-muted"
                                    value="{{ Auth::user()->nik }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control"
                                    value="{{ $calon->nama_lengkap ?? Auth::user()->nama }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="{{ $calon->tempat_lahir ?? old('tempat_lahir') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ $calon->tanggal_lahir ?? old('tanggal_lahir') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="" disabled
                                        {{ empty($calon->jenis_kelamin) ? 'selected' : '' }}>-- Pilih Jenis Kelamin --
                                    </option>
                                    <option value="Laki-laki"
                                        {{ ($calon->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                    </option>
                                    <option value="Perempuan"
                                        {{ ($calon->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Agama</label>
                                <select name="agama" class="form-select" required>
                                    <option value="" disabled {{ empty($calon->agama) ? 'selected' : '' }}>--
                                        Pilih Agama --</option>
                                    <option value="Islam" {{ ($calon->agama ?? '') == 'Islam' ? 'selected' : '' }}>
                                        Islam</option>
                                    <option value="Kristen Protestan"
                                        {{ ($calon->agama ?? '') == 'Kristen Protestan' ? 'selected' : '' }}>Kristen
                                        Protestan</option>
                                    <option value="Kristen Katolik"
                                        {{ ($calon->agama ?? '') == 'Kristen Katolik' ? 'selected' : '' }}>Kristen
                                        Katolik</option>
                                    <option value="Hindu" {{ ($calon->agama ?? '') == 'Hindu' ? 'selected' : '' }}>
                                        Hindu</option>
                                    <option value="Buddha" {{ ($calon->agama ?? '') == 'Buddha' ? 'selected' : '' }}>
                                        Buddha</option>
                                    <option value="Khonghucu"
                                        {{ ($calon->agama ?? '') == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                                <input type="tel" name="no_hp" class="form-control"
                                    value="{{ $calon->no_hp ?? old('no_hp') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Lulusan Tahun</label>
                                <input type="number" name="lulusan_tahun" class="form-control"
                                    value="{{ $calon->lulusan_tahun ?? old('lulusan_tahun') }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ $calon->alamat ?? old('alamat') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-5 py-2.5 rounded-3"><i
                                    class="fas fa-save me-2"></i> Simpan Data</button>
                        </div>
                    </form>

                    <div class="card card-form p-4 p-md-5 bg-white">
                        <h4 class="fw-bold text-dark mb-1">Upload Bukti Pembayaran</h4>
                        <p class="text-muted small">Kirim bukti transfer biaya pendaftaran untuk diverifikasi.</p>
                        <hr class="mb-4" style="color: #e5dbff;">

                        <div class="alert alert-warning d-flex align-items-center shadow-sm p-3 mb-4" role="alert">
                            <i class="fas fa-wallet fa-lg me-3"></i>
                            <div>
                                Total Biaya yang harus dibayar: <strong>Rp 5.000.000</strong>
                            </div>
                        </div>

                        <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="calon_mahasiswa_id" value="{{ Auth::id() }}">
                            <input type="hidden" name="nama_lengkap" value="{{ Auth::user()->nama }}">
                            <input type="hidden" name="fakultas_id" value="{{ Auth::user()->fakultas_id }}">
                            <input type="hidden" name="nama_fakultas" value="{{ Auth::user()->nama_fakultas }}">
                            <input type="hidden" name="program_studi_id"
                                value="{{ Auth::user()->program_studi_id }}">
                            <input type="hidden" name="nama_programstudi"
                                value="{{ Auth::user()->nama_programstudi }}">

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Pilih File Bukti Pembayaran</label>
                                <input type="file" name="bukti_pembayaran" class="form-control"
                                    accept="image/*,.pdf" required>
                                <div class="form-text text-muted small mt-1">Format file yang didukung: JPG, PNG, atau
                                    PDF (Maks. 2MB)</div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success px-5 py-2.5 rounded-3">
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
