<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - KursusKu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #eff6ff, #bfdbfe);
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #102c64, #2563eb);
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }

        .navbar-brand {
            color: white !important;
            font-size: 24px;
            font-weight: 800;
        }

        .navbar-nav .nav-link {
            color: #dbeafe !important;
            margin-left: 12px;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: white !important;
            font-weight: bold;
        }

        /* LOGIN BACKGROUND */
        .login-wrapper {
            min-height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
            position: relative;
            overflow: hidden;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.10);
        }

        .circle-one {
            width: 300px;
            height: 300px;
            top: 20px;
            left: -100px;
        }

        .circle-two {
            width: 400px;
            height: 400px;
            bottom: -180px;
            right: -100px;
        }

        /* LOGIN CARD */
        .login-card {
            width: 100%;
            max-width: 460px;
            background: white;
            padding: 42px;
            border-radius: 25px;
            box-shadow: 0 20px 55px rgba(30,64,175,0.16);
            position: relative;
            z-index: 1;
        }

        /* LOGIN ICON */
        .login-icon {
            width: 85px;
            height: 85px;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            color: white;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(37,99,235,0.25);
        }

        /* TITLE */
        .login-title {
            color: #173675;
            font-size: 29px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 8px;
        }

        .login-description {
            color: #64748b;
            text-align: center;
            font-size: 14px;
            margin-bottom: 30px;
        }

        /* FORM */
        .form-label {
            color: #1e3a8a;
            font-weight: 650;
            margin-bottom: 9px;
        }

        .input-group-text {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #2563eb;
            border-radius: 12px 0 0 12px;
            padding: 12px 15px;
        }

        .form-control {
            border: 1px solid #dbeafe;
            padding: 13px;
            font-size: 14px;
        }

        .input-group > .form-control {
            border-radius: 0 12px 12px 0;
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #3b82f6;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }

        .password-toggle {
            border-radius: 0 12px 12px 0;
            border-color: #dbeafe;
            color: #2563eb;
            background: #eff6ff;
        }

        .password-toggle:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .form-check-label {
            color: #64748b;
            font-size: 14px;
        }

        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        /* BUTTON LOGIN */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #1d4ed8, #3b82f6);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0 6px 15px rgba(37,99,235,0.22);
        }

        .btn-login:hover {
            background: linear-gradient(90deg, #1e40af, #2563eb);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(37,99,235,0.3);
        }

        /* FOOTER */
        .login-footer {
            border-top: 1px solid #e2e8f0;
            margin-top: 25px;
            padding-top: 20px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        .back-link {
            display: inline-block;
            margin-top: 8px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            color: #1e40af;
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .login-card {
                padding: 30px 22px;
            }

            .login-title {
                font-size: 25px;
            }

            .navbar-nav .nav-link {
                margin-left: 0;
            }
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

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="bi bi-house-door"></i>
                        Beranda
                    </a>
                </li>

                <!-- PENDAFTARAN -->
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('enrollments.create') }}">
                        <i class="bi bi-person-plus"></i>
                        Pendaftaran
                    </a>
                </li>

                <!-- COURSE -->
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('courses.index') }}">
                        <i class="bi bi-book"></i>
                        Course
                    </a>
                </li>

                <!-- ENROLLMENT -->
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('enrollments.index') }}">
                        <i class="bi bi-clipboard-check"></i>
                        Enrollment
                    </a>
                </li>

                <!-- PROFIL -->
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('profile') }}">
                        <i class="bi bi-person-circle"></i>
                        Profil
                    </a>
                </li>

                <!-- LOGIN -->
                <li class="nav-item">
                    <a class="nav-link active"
                       href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- HALAMAN LOGIN -->
<div class="login-wrapper">

    <div class="circle circle-one"></div>
    <div class="circle circle-two"></div>

    <div class="login-card">

        <!-- ICON -->
        <div class="login-icon">
            <i class="bi bi-book-half"></i>
        </div>

        <!-- TITLE -->
        <h2 class="login-title">
            Selamat Datang!
        </h2>

        <p class="login-description">
            Masuk ke akun KursusKu untuk melanjutkan pembelajaran.
        </p>

        <!-- PESAN SUKSES -->
        @if(session('success'))

            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>

        @endif

        <!-- PESAN ERROR -->
        @if($errors->any())

            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>

        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <!-- USERNAME / EMAIL -->
            <div class="mb-4">

                <label for="login" class="form-label">
                    Username atau Email
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-person-fill"></i>
                    </span>

                    <input type="text"
                           name="login"
                           id="login"
                           class="form-control"
                           placeholder="Masukkan username atau email"
                           value="{{ old('login') }}"
                           required
                           autofocus>

                </div>

            </div>

            <!-- PASSWORD -->
            <div class="mb-3">

                <label for="password" class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </span>

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           required>

                    <button type="button"
                            class="btn password-toggle"
                            onclick="togglePassword()">

                        <i class="bi bi-eye" id="eyeIcon"></i>

                    </button>

                </div>

            </div>

            <!-- INGAT SAYA -->
            <div class="form-check mb-4">

                <input type="checkbox"
                       name="remember"
                       value="1"
                       id="remember"
                       class="form-check-input">

                <label for="remember" class="form-check-label">
                    Ingat saya
                </label>

            </div>

            <!-- BUTTON LOGIN -->
            <button type="submit" class="btn btn-login">

                <i class="bi bi-box-arrow-in-right"></i>
                Masuk Sekarang

            </button>

        </form>

        <!-- FOOTER -->
        <div class="login-footer">

            <p>
                <i class="bi bi-mortarboard-fill"></i>
                Platform pembelajaran teknologi dan pemrograman web.
            </p>

            <a href="{{ route('home') }}" class="back-link">

                <i class="bi bi-arrow-left"></i>
                Kembali ke Beranda

            </a>

        </div>

    </div>

</div>


<!-- JAVASCRIPT PASSWORD -->
<script>
    function togglePassword() {

        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {

            password.type = 'text';

            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');

        } else {

            password.type = 'password';

            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');

        }
    }
</script>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>