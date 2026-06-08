<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendaftaran Mahasiswa Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg,
                    #eaf9ff,
                    #dff6ff,
                    #f8fdff);
            min-height: 100vh;
        }

        .navbar-admin {
            background: linear-gradient(135deg,
                    #00b4ff,
                    #4cc9ff);
        }

        .report-card {
            border: none;
            border-radius: 30px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 50px rgba(0, 180, 255, .12);
            overflow: hidden;
        }

        .report-card::before {
            content: "";
            display: block;
            height: 8px;
            background: linear-gradient(90deg,
                    #00b4ff,
                    #4cc9ff,
                    #7bdfff);
        }

        .table th {
            background: linear-gradient(135deg,
                    #00b4ff,
                    #4cc9ff);
            color: white;
            text-align: center;
            border: none;
        }

        .table {
            border-radius: 18px;
            overflow: hidden;
        }

        .table-hover tbody tr:hover {
            background: #f0fbff;
        }

        .btn-admin {
            background: linear-gradient(135deg,
                    #00b4ff,
                    #4cc9ff);
            border: none;
            color: white;
            border-radius: 14px;
            font-weight: 600;
        }

        .btn-admin:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 180, 255, .25);
        }

        .btn-outline-primary {
            border-color: #00b4ff;
            color: #00b4ff;
            border-radius: 14px;
        }

        .btn-outline-primary:hover {
            background: #00b4ff;
            border-color: #00b4ff;
        }

        .bukti-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 15px;
            border: 3px solid #d9f1ff;
            transition: .3s;
        }

        .bukti-img:hover {
            transform: scale(1.08);
        }

        .badge.bg-primary {
            background: #00b4ff !important;
        }

        .badge.bg-success {
            background: #00c896 !important;
        }

        .badge.bg-danger {
            background: #ff5f7a !important;
        }

        .badge.bg-warning {
            background: #ffd166 !important;
            color: #333 !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin shadow-sm no-print">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-user-shield me-2"></i>
                Panel Admin
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-light btn-sm fw-bold text-danger">

                    <i class="fas fa-sign-out-alt me-1"></i>
                    Logout

                </button>
            </form>

        </div>
    </nav>

    <div class="container py-5">

        <div class="card report-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

                    <div>

                        <h3 class="fw-bold mb-1">
                            <i class="fas fa-file-chart-column me-2 text-info"></i>
                            Laporan Pendaftaran Mahasiswa Baru
                        </h3>

                        <p class="text-muted mb-0">
                            Total Pendaftar :

                            <span class="badge rounded-pill px-3 py-2" style="background:#00b4ff;">
                                {{ $data_maba->count() }} Orang
                            </span>

                        </p>

                    </div>

                    <div class="d-flex gap-2 no-print">

                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">

                            <i class="fas fa-arrow-left me-1"></i>
                            Dashboard

                        </a>

                        <button onclick="window.print()" class="btn btn-admin">

                            <i class="fas fa-print me-1"></i>
                            Cetak

                        </button>

                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>

                            <tr>
                                <th width="60">No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Kontak & Alamat</th>
                                <th>Lulusan</th>
                                <th>Bukti Bayar</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($data_maba as $index => $maba)
                                <tr>

                                    <td class="text-center fw-bold">
                                        {{ $index + 1 }}
                                    </td>

                                    <td>
                                        {{ $maba->nik ?? '-' }}
                                    </td>

                                    <td>

                                        <div class="fw-bold">
                                            {{ $maba->nama ?? $maba->name }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $maba->email }}
                                        </small>

                                    </td>

                                    <td>

                                        <div>
                                            {{ $maba->no_hp ?? '-' }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $maba->alamat ?? '-' }}
                                        </small>

                                    </td>

                                    <td class="text-center">
                                        {{ $maba->lulusan_tahun ?? '-' }}
                                    </td>

                                    <td class="text-center">

                                        @if ($maba->pembayaran && $maba->pembayaran->bukti_pembayaran)
                                            <a href="{{ asset('uploads/' . $maba->pembayaran->bukti_pembayaran) }}"
                                                target="_blank">

                                                <img src="{{ asset('uploads/' . $maba->pembayaran->bukti_pembayaran) }}"
                                                    alt="Bukti Bayar" class="bukti-img">

                                            </a>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                Belum Upload
                                            </span>
                                        @endif

                                    </td>

                                    <td class="text-center">

                                        @if ($maba->pembayaran && $maba->pembayaran->bukti_pembayaran)
                                            <span class="badge bg-success">
                                                Sudah Bayar
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Belum Bayar
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="text-center py-4 text-muted">

                                        Belum ada data pendaftar

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
