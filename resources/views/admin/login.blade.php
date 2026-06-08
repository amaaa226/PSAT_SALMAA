<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN KHUSUS ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #dff6ff, #b8e8ff, #eaf9ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card-admin-login {
            border: none;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 20px 50px rgba(0, 140, 255, 0.15);
            overflow: hidden;
            position: relative;
        }

        .card-admin-login::before {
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

        .icon-admin {
            width: 90px;
            height: 90px;
            margin: auto;
            border-radius: 50%;
            background: linear-gradient(135deg,
                    #00b4ff,
                    #4cc9ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 10px 25px rgba(0, 180, 255, .3);
        }

        h4 {
            color: #0d6efd;
            font-weight: 700;
        }

        .form-label {
            color: #4a6fa5;
            font-size: .85rem;
        }

        .form-control,
        .input-group-text {
            border: 1px solid #d8efff;
            background: #f8fdff;
        }

        .form-control {
            border-radius: 15px;
            padding: 12px;
        }

        .form-control:focus {
            border-color: #4cc9ff;
            box-shadow: 0 0 0 .2rem rgba(76, 201, 255, .25);
        }

        .input-group-text {
            border-radius: 15px 0 0 15px;
        }

        .btn-login {
            background: linear-gradient(135deg,
                    #00b4ff,
                    #4cc9ff);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 600;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 180, 255, .3);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-admin-login p-4 bg-white">

                    <div class="text-center mb-4">

                        <div class="icon-admin mb-3">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>

                        <h4>PANEL ADMIN</h4>

                        <p class="text-muted">
                            Sistem Informasi Pendaftaran Mahasiswa Baru
                        </p>

                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            <i class="fas fa-exclamation-triangle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login.proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">EMAIL ADMIN</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i
                                        class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control bg-light"
                                    placeholder="admin@gmail.com" required value="{{ old('email') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control bg-light"
                                    placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login w-100 py-3">
                            <i class="fas fa-right-to-bracket me-2"></i>
                            Masuk Ke Sistem
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
