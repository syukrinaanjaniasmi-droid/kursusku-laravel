<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'KursusKu')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #eaf2ff, #f5f8ff);
            font-family: Arial, sans-serif;
            color: #172d55;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: linear-gradient(90deg, #142b59, #2054a5);
            padding: 8px 0;
            box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        }

        .navbar-brand {
            color: white !important;
            font-size: 23px;
            font-weight: bold;
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 600;
            padding: 6px 14px !important;
            transition: none !important;
            transform: none !important;
        }

        .navbar-nav .nav-link:hover {
            color: #b9d7ff !important;
            transform: none !important;
        }

        .navbar-nav .nav-link:active {
            background: rgba(0,0,0,0.20);
            box-shadow: inset 0 3px 5px rgba(0,0,0,0.25);
            transform: none !important;
        }

        .navbar-toggler {
            border: 1px solid white;
            transition: none !important;
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        /* KONTEN UTAMA: LEBIH SEMPIT SUPAYA KETENGAH */
        main.container {
            max-width: 1000px;
            padding-top: 18px;
            padding-bottom: 30px;
            flex: 1 0 auto;
        }

        /* HERO SECTION */
        .hero-section {
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
            background: linear-gradient(135deg, #ffffff 60%, #eef5ff 100%);
            padding: 15px 20px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(30, 70, 140, 0.08);
            border: 1px solid #dce8ff;
            margin-bottom: 22px;
        }

        .hero-badge {
            display: inline-block;
            background: #e0edff;
            color: #1755c5;
            padding: 6px 16px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 13px;
        }

        .hero-section h1 {
            color: #142b59;
            line-height: 1.2;
        }

        .hero-section .lead {
            line-height: 1.5;
        }

        .hero-image-container {
            display: flex;
            justify-content: center;
        }

        .hero-image-box {
            background: #fff;
            border: 1px solid #dce8ff;
            border-radius: 16px;
            padding: 8px;
            box-shadow: 0 6px 18px rgba(30, 70, 140, 0.10);
        }

        .hero-image {
            display: block;
            width: 100%;
            max-width: 170px;
            height: 150px;
            object-fit: contain;
            border-radius: 12px;
        }

        /* TOMBOL */
        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: bold;
            transition: none !important;
            transform: none !important;
        }

        .btn-primary:hover {
            background: #1748b5;
            border-color: #1748b5;
            transform: none !important;
        }

        .btn-primary:active {
            box-shadow: inset 0 3px 5px rgba(0,0,0,0.25);
            transform: none !important;
        }

        .btn-outline-primary {
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: bold;
            transition: none !important;
            transform: none !important;
        }

        .btn-sm {
            padding: 6px 14px;
        }

        /* JUDUL SECTION */
        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .course-section h2 {
            color: #142b59;
            font-size: 1.7rem;
            position: relative;
            padding-left: 14px;
        }

        .course-section h2::before {
            content: "";
            position: absolute;
            left: 0;
            top: 15%;
            height: 70%;
            width: 5px;
            border-radius: 5px;
            background: linear-gradient(180deg, #2563eb, #38bdf8);
        }

        /* DAFTAR KURSUS: DUA KOLOM, LEBIH PENDEK, JARAK LEBIH LEBAR, KETENGAH */
        .course-section {
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .course-section .row {
            --bs-gutter-x: 3rem;   /* jarak antar kolom */
            row-gap: 36px;         /* jarak antar baris */
            justify-content: center;
        }

        .course-card {
            border: 1px solid #dce7fa;
            border-top: 4px solid #2563eb;
            border-radius: 14px;
            background: white;
            box-shadow: 0 4px 14px rgba(30, 70, 140, 0.08);
            transition: none !important;
            transform: none !important;
            width: 100%;
            min-height: 0;
            height: auto;
        }

        .course-card .card-body {
            padding: 14px 18px;
            min-height: 0;
        }

        .course-card:hover {
            transform: none !important;
            box-shadow: 0 4px 14px rgba(30, 70, 140, 0.08);
        }

        .course-code {
            display: inline-block;
            background: #eaf2ff;
            color: #1555c0;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
        }

        .course-title {
            margin: 8px 0 6px;
            font-size: 17px;
            color: #142b59;
        }

        .course-card p {
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        /* FOOTER */
        footer {
            background: #142b59;
            color: white;
            text-align: center;
            padding: 12px;
            margin-top: auto;
            flex-shrink: 0;
        }

        /* TAMPILAN HP */
        @media (max-width: 767px) {
            .hero-section {
                padding: 18px;
            }

            .hero-section h1 {
                font-size: 28px;
            }

            .hero-image {
                height: 140px;
            }

            .section-head {
                flex-wrap: wrap;
                gap: 8px;
            }

            .course-card {
                min-height: 0;
            }

            .course-card .card-body {
                min-height: 0;
                padding: 14px;
            }

            .course-section .row {
                --bs-gutter-x: 1rem;
                row-gap: 20px;
            }
        }
    </style>
    @yield('styles')
</head>

<body>

    <!-- NAVBAR -->
    @include('partials.navbar')

    <!-- KONTEN HALAMAN -->
    <main class="container">

        <!-- PESAN SUKSES -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <!-- FOOTER -->
    <footer>
        <p class="mb-0">
            &copy; {{ date('Y') }} KursusKu.
            Platform Pembelajaran Syukrina Anjani Asmi
        </p>
    </footer>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @yield('scripts')
</body>
</html>