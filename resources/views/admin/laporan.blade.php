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
            background: linear-gradient(135deg, #eaf9ff, #dff6ff, #f8fdff);
            min-height: 100vh;
        }

        .navbar-admin {
            background: linear-gradient(135deg, #00b4ff, #4cc9ff);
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
            background: linear-gradient(90deg, #00b4ff, #4cc9ff, #7bdfff);
        }

        .table th {
            background: linear-gradient(135deg, #00b4ff, #4cc9ff) !important;
            color: white !important;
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
            background: linear-gradient(135deg, #00b4ff, #4cc9ff);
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
            color: white;
        }

        .bukti-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #00b4ff;
            transition: .3s;
            display: inline-block;
        }

        .bukti-img:hover {
            transform: scale(1.1);
        }

        .badge.bg-primary { background: #00b4ff !important; }
        .badge.bg-success { background: #00c896 !important; color: white !important; }
        .badge.bg-danger { background: #ff5f7a !important; color: white !important; }
        .badge.bg-warning { background: #ffd166 !important; color: #333 !important; }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: #000 !important; }
            .report-card { box-shadow: none !important; border: none !important; background: transparent !important; }
            .report-card::before { display: none !important; }
            .table th {
                background: #00b4ff !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin shadow-sm no-print">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-user-shield me-2"></i> Panel Admin
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light btn-sm fw-bold text-danger">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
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
                            <i class="fas fa-file-invoice me-2 text-info"></i> Laporan Pendaftaran Mahasiswa Baru
                        </h3>
                        <p class="text-muted mb-0">
                            Total Pendaftar :
                            <span class="badge rounded-pill px-3 py-2 text-white" style="background:#00b4ff;">
                                {{ $data_maba ? $data_maba->count() : 0 }} Orang
                            </span>
                        </p>
                    </div>

                    <div class="d-flex gap-2 no-print">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i> Dashboard
                        </a>
                        <button onclick="window.print()" class="btn btn-admin">
                            <i class="fas fa-print me-1"></i> Cetak Laporan
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="60">No</th>
                                <th>NIK</th>
                                <th>Nama Lengkap</th>
                                <th>Kontak & Alamat</th>
                                <th>Lulusan</th>
                                <th>Bukti Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data_maba as $index => $maba)
                                @php
                                    // 1. Ambil data cadangan detail maba
                                    $allCalon = \App\Models\CalonMahasiswa::all();
                                    $detailMaba = $allCalon->filter(function($item) use ($maba) {
                                        return strtolower($item->nama_lengkap) == strtolower($maba->nama) || $item->NIK == $maba->nik;
                                    })->first() ?? $allCalon->skip($index)->first();

                                    // 2. Sistem Pelacakan Bukti Pembayaran Cadangan (Multi-Skenario Relasi)
                                    $namaFileBukti = $maba->bukti_pembayaran ?? null;

                                    if (!$namaFileBukti && $maba->pembayaran) {
                                        $namaFileBukti = $maba->pembayaran->bukti_pembayaran;
                                    }

                                    if (!$namaFileBukti && $detailMaba) {
                                        // Cari langsung ke tabel pembayarans menggunakan id calon mahasiswa
                                        $pembayaranAlternatif = \App\Models\Pembayaran::where('calon_mahasiswa_id', $detailMaba->id)->first();
                                        $namaFileBukti = $pembayaranAlternatif ? $pembayaranAlternatif->bukti_pembayaran : null;
                                    }

                                    // 3. Deteksi Path URL Gambar (Mencari di folder uploads maupun storage)
                                    $urlGambar = null;
                                    if ($namaFileBukti) {
                                        if (file_exists(public_path('uploads/pembayaran/' . $namaFileBukti))) {
                                            $urlGambar = asset('uploads/pembayaran/' . $namaFileBukti);
                                        } else {
                                            $urlGambar = asset('storage/pembayaran/' . $namaFileBukti);
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td class="text-center fw-bold">{{ $index + 1 }}</td>

                                    <td>{{ $maba->nik ?? ($detailMaba ? $detailMaba->NIK : '-') }}</td>

                                    <td>
                                        <div class="fw-bold">{{ $detailMaba ? $detailMaba->nama_lengkap : ($maba->nama ?? '-') }}</div>
                                        @if($maba->email)
                                            <small class="text-muted d-block">{{ $maba->email }}</small>
                                        @endif
                                    </td>

                                    <td>
                                        <div>{{ $maba->no_hp ?? ($detailMaba ? $detailMaba->no_hp : '-') }}</div>
                                        <small class="text-muted d-block">{{ $maba->alamat ?? ($detailMaba ? $detailMaba->alamat : '-') }}</small>
                                    </td>

                                    <td class="text-center">{{ $maba->lulusan_tahun ?? ($detailMaba ? $detailMaba->lulusan_tahun : '-') }}</td>

                                    <td class="text-center">
                                        @if ($namaFileBukti)
                                            <a href="{{ $urlGambar }}" target="_blank">
                                                <img src="{{ $urlGambar }}" alt="Bukti" class="bukti-img" onerror="this.onerror=null;this.src='{{ asset('storage/' . $namaFileBukti) }}';">
                                            </a>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Upload</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        @if ($namaFileBukti)
                                            <span class="badge bg-success">Sudah Bayar</span>
                                        @else
                                            <span class="badge bg-danger">Belum Bayar</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data pendaftar</td>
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
