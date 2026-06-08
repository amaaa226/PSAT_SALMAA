<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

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

        .hero-card {
            border: none;
            border-radius: 30px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 20px 50px rgba(0, 180, 255, .12);
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg,
                    #00b4ff,
                    #4cc9ff,
                    #7bdfff);
        }

        .menu-card {
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 40px rgba(0, 180, 255, .10);
            transition: .35s;
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0, 180, 255, .18);
        }

        .icon-box {
            width: 100px;
            height: 100px;
            margin: auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg,
                    #00b4ff,
                    #4cc9ff);
            color: white;
            box-shadow: 0 10px 25px rgba(0, 180, 255, .25);
        }

        .btn-admin {
            background: linear-gradient(135deg,
                    #00b4ff,
                    #4cc9ff);
            border: none;
            color: white;
            border-radius: 15px;
            font-weight: 600;
            padding: 12px;
            transition: .3s;
        }

        .btn-admin:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 180, 255, .25);
        }

        .hero-title {
            color: #0d6efd;
            font-weight: 700;
        }

        .hero-subtitle {
            color: #6c8fb3;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin shadow-sm">
        <div class="container">

            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-user-shield me-2"></i>
                Panel Admin
            </a>

            <form action="{{ route('admin.logout') }}" method="POST" class="ms-auto">
                @csrf

                <button type="submit" class="btn btn-light fw-bold px-4 rounded-pill">

                    <i class="fas fa-sign-out-alt me-1"></i>
                    Logout

                </button>
            </form>

        </div>
    </nav>

    <div class="container py-5">

        <div class="hero-card p-5 text-center mb-5">

            <div class="mb-4">
                <i class="fas fa-graduation-cap fa-4x text-info"></i>
            </div>

            <h1 class="hero-title">
                Dashboard Admin
            </h1>

            <p class="hero-subtitle mb-0">
                Kelola pendaftaran mahasiswa baru, verifikasi pembayaran,
                dan pantau seluruh data peserta dengan mudah.
            </p>

        </div>

        <div class="row justify-content-center">

            <div class="col-lg-4 col-md-6">

                <div class="card menu-card">

                    <div class="card-body text-center p-4">

                        <div class="icon-box mb-4">
                            <i class="fas fa-file-invoice-dollar fa-3x"></i>
                        </div>

                        <h5 class="fw-bold">
                            Laporan & Pembayaran
                        </h5>

                        <p class="text-muted small">
                            Lihat data mahasiswa baru dan bukti pembayaran yang telah diupload.
                        </p>

                        <a href="{{ route('admin.laporan') }}" class="btn btn-admin w-100 fw-bold">

                            <i class="fas fa-eye me-1"></i>
                            Buka Laporan

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
```
