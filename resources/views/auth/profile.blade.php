<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - KursusKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #eff6ff, #dbeafe, #f8fafc);
            color: #1e293b;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #102c64, #2563eb);
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }
        .navbar-brand { color: white !important; font-size: 24px; font-weight: 800; }
        .navbar-nav .nav-link {
            color: #dbeafe !important;
            margin-left: 12px;
            font-weight: 500;
            transition: 0.3s;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active { color: white !important; font-weight: bold; }

        /* HEADER PROFIL */
        .page-header { margin-top: 35px; margin-bottom: 25px; }
        .page-header h2 { color: #173675; font-weight: 800; }
        .page-header p { color: #64748b; }

        /* PROFILE CARD */
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 35px rgba(30,64,175,0.09);
            border: 1px solid #e2e8f0;
            height: 100%;
            transition: 0.3s;
        }
        .profile-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(30,64,175,0.13);
        }

        /* PROFILE TOP */
        .profile-top {
            background: linear-gradient(135deg, #1e40af, #60a5fa);
            padding: 25px;
            border-radius: 17px;
            color: white;
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
        }
        .avatar {
            width: 78px;
            height: 78px;
            min-width: 78px;
            background: white;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 800;
            border: 4px solid rgba(255,255,255,0.4);
        }
        .profile-top h4 { font-weight: 800; margin-bottom: 5px; overflow-wrap: anywhere; }
        .profile-top p { margin: 0; color: #dbeafe; font-size: 14px; overflow-wrap: anywhere; }

        /* SECTION TITLE */
        .section-title { color: #173675; font-weight: 750; font-size: 20px; margin-bottom: 20px; }

        /* INFO BOX */
        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 13px;
            display: flex;
            align-items: center;
            gap: 13px;
        }
        .info-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 11px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }
        .info-content small { color: #64748b; display: block; margin-bottom: 4px; }
        .info-content strong { color: #1e293b; font-size: 15px; overflow-wrap: anywhere; }

        /* FORM PASSWORD */
        .form-label { font-weight: 600; color: #334155; margin-bottom: 8px; }
        .form-control {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }
        .password-group .form-control { border-radius: 10px 0 0 10px; }
        .password-toggle {
            background: #eff6ff;
            border: 1px solid #cbd5e1;
            border-radius: 0 10px 10px 0;
            color: #2563eb;
        }
        .password-toggle:hover { background: #dbeafe; color: #1d4ed8; }

        /* BUTTON */
        .btn-blue {
            width: 100%;
            background: linear-gradient(90deg, #1d4ed8, #3b82f6);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-blue:hover { background: #1e40af; color: white; transform: translateY(-2px); }
        .btn-home {
            border: 1px solid #2563eb;
            color: #2563eb;
            background: white;
            border-radius: 10px;
            padding: 10px 18px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-home:hover { background: #2563eb; color: white; }
        .btn-logout { border-radius: 10px; padding: 12px; font-weight: bold; }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .navbar-nav .nav-link { margin-left: 0; }
        }
        @media (max-width: 576px) {
            .profile-card { padding: 20px; }
            .profile-top { padding: 18px; gap: 12px; }
            .avatar { width: 65px; height: 65px; min-width: 65px; font-size: 27px; }
            .profile-top h4 { font-size: 18px; }
            .page-header { margin-top: 25px; }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-book-half"></i> KursusKu
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('enrollments.create') }}">
                        <i class="bi bi-person-plus"></i> Pendaftaran
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('courses.index') }}">
                        <i class="bi bi-book"></i> Course
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('enrollments.index') }}">
                        <i class="bi bi-clipboard-check"></i> Enrollment
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('profile') }}">
                        <i class="bi bi-person-circle"></i> Profil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- KONTEN PROFIL -->
<div class="container">

    <!-- HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-person-circle"></i> Profil Saya</h2>
            <p class="mb-0">Kelola informasi akun dan keamanan Anda.</p>
        </div>
        <a href="{{ route('home') }}" class="btn-home">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <!-- PESAN SUKSES -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- PESAN ERROR -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        <!-- INFORMASI PROFIL -->
        <div class="col-lg-6">
            <div class="profile-card">

                <!-- IDENTITAS -->
                <div class="profile-top">
                    <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                    <div>
                        <h4>{{ $user->name }}</h4>
                        <p><i class="bi bi-envelope"></i> {{ $user->email }}</p>
                    </div>
                </div>

                <h5 class="section-title">
                    <i class="bi bi-person-vcard"></i> Informasi Akun
                </h5>

                <!-- USERNAME -->
                <div class="info-box">
                    <div class="info-icon"><i class="bi bi-person"></i></div>
                    <div class="info-content">
                        <small>Username</small>
                        <strong>{{ $user->username ?? '-' }}</strong>
                    </div>
                </div>

                <!-- EMAIL -->
                <div class="info-box">
                    <div class="info-icon"><i class="bi bi-envelope"></i></div>
                    <div class="info-content">
                        <small>Email</small>
                        <strong>{{ $user->email }}</strong>
                    </div>
                </div>

                <!-- ROLE -->
                <div class="info-box">
                    <div class="info-icon"><i class="bi bi-shield-check"></i></div>
                    <div class="info-content">
                        <small>Role Pengguna</small>
                        <strong>{{ ucfirst($user->role ?? 'user') }}</strong>
                    </div>
                </div>

                <!-- STATUS -->
                <div class="info-box">
                    <div class="info-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="info-content">
                        <small>Status Akun</small>
                        <strong class="text-success">Aktif</strong>
                    </div>
                </div>

                <!-- WAKTU DITAMPILKAN -->
                <div class="info-box mb-0">
                    <div class="info-icon"><i class="bi bi-clock-history"></i></div>
                    <div class="info-content">
                        <small>Waktu Ditampilkan</small>
                        <strong>{{ now()->format('d/m/Y H:i') }}</strong>
                    </div>
                </div>

            </div>
        </div>

        <!-- KEAMANAN AKUN -->
        <div class="col-lg-6">
            <div class="profile-card">

                <h4 class="section-title">
                    <i class="bi bi-shield-lock"></i> Keamanan Akun
                </h4>

                <p class="text-secondary small mb-4">
                    Perbarui password secara berkala untuk menjaga keamanan akun KursusKu.
                </p>

                <!-- FORM GANTI PASSWORD -->
                <form action="{{ route('password.change') }}" method="POST">
                    @csrf

                    <!-- PASSWORD LAMA -->
                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <div class="input-group password-group">
                            <input type="password" name="current_password" id="current_password"
                                   class="form-control" placeholder="Masukkan password saat ini" required>
                            <button type="button" class="btn password-toggle"
                                    onclick="togglePassword('current_password', 'eye1')">
                                <i class="bi bi-eye" id="eye1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PASSWORD BARU -->
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group password-group">
                            <input type="password" name="password" id="password"
                                   class="form-control" placeholder="Masukkan password baru"
                                   minlength="8" required>
                            <button type="button" class="btn password-toggle"
                                    onclick="togglePassword('password', 'eye2')">
                                <i class="bi bi-eye" id="eye2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="mb-4">
                        <label class="form-label">Ulangi Password Baru</label>
                        <div class="input-group password-group">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control" placeholder="Ulangi password baru"
                                   minlength="8" required>
                            <button type="button" class="btn password-toggle"
                                    onclick="togglePassword('password_confirmation', 'eye3')">
                                <i class="bi bi-eye" id="eye3"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-blue">
                        <i class="bi bi-key-fill"></i> Ganti Password
                    </button>
                </form>

                <hr class="my-4">

                <!-- LOGOUT -->
                <h5 class="fw-bold mb-2">
                    <i class="bi bi-box-arrow-right text-danger"></i> Keluar dari Akun
                </h5>

                <p class="text-secondary small">
                    Klik tombol di bawah jika ingin mengakhiri sesi akun Anda.
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-logout w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>

<!-- JAVASCRIPT -->
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>