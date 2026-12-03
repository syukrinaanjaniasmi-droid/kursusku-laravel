<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Kursus - KursusKu</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Arial, sans-serif; }

        body {
            min-height: 100vh;
            padding: 28px 15px;
            background: linear-gradient(180deg, #142b59 0, #2563eb 280px, #eef4ff 280px) no-repeat #eef4ff;
        }

        .container { max-width: 640px; margin: auto; }

        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: #fff; font-size: 32px; letter-spacing: .5px; margin-bottom: 4px; }
        .header p { color: #dbe8ff; font-size: 15px; }

        .form-card {
            background: #fff;
            padding: 30px 34px;
            border-radius: 20px;
            box-shadow: 0 16px 40px rgba(20, 43, 89, .18);
        }
        .form-card h2 { color: #142b59; font-size: 23px; margin-bottom: 4px; }
        .description { color: #64748b; font-size: 14px; margin-bottom: 22px; padding-bottom: 16px; border-bottom: 1px solid #e5edfb; }

        /* Email dan Nomor HP berdampingan */
        form { display: grid; grid-template-columns: 1fr 1fr; column-gap: 14px; }
        form > * { grid-column: 1 / -1; min-width: 0; }
        form > .form-group:nth-of-type(3) { grid-column: 1; }
        form > .form-group:nth-of-type(4) { grid-column: 2; }

        .form-group { margin-bottom: 16px; }

        label { display: block; margin-bottom: 6px; color: #1e3a66; font-size: 14px; font-weight: 600; }

        input, select {
            display: block;
            width: 100%;
            height: 44px;
            padding: 0 13px;
            font-size: 14px;
            color: #172d55;
            background: #f8faff;
            border: 1px solid #cbd8ee;
            border-radius: 10px;
            outline: none;
        }
        select { cursor: pointer; }
        input:focus, select:focus { background: #fff; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, .18); }

        input[type="file"] { height: auto; padding: 8px; border-style: dashed; cursor: pointer; }
        input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 7px 14px;
            color: #1d4ed8;
            background: #e0edff;
            border: none;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
        }
        small { display: block; margin-top: 5px; font-size: 12px; }

        .error { color: #dc3545; font-size: 13px; margin-top: 5px; }

        .alert { padding: 12px 14px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }
        .alert-success { background: #d1e7dd; color: #0f5132; border-left: 4px solid #198754; }
        .alert-error { background: #f8d7da; color: #842029; border-left: 4px solid #dc3545; }

        .btn-submit {
            width: 100%;
            margin-top: 6px;
            padding: 13px;
            color: #fff;
            background: linear-gradient(90deg, #1d4ed8, #2563eb);
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-submit:hover { background: #1e40af; }

        .back { display: block; text-align: center; margin-top: 18px; color: #1d4ed8; font-size: 14px; text-decoration: none; }
        .back:hover { text-decoration: underline; }

        .footer { text-align: center; margin-top: 20px; color: #64748b; font-size: 13px; }

        @media (max-width: 500px) {
            .form-card { padding: 22px 18px; }
            .header h1 { font-size: 26px; }
            form > .form-group:nth-of-type(3),
            form > .form-group:nth-of-type(4) { grid-column: 1 / -1; }
        }

        /* ===== TAMPILAN DUA PANEL ===== */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 12% 15%, #3b82f6 0, transparent 38%),
                        radial-gradient(circle at 90% 90%, #06b6d4 0, transparent 35%),
                        #0b1a3a;
        }

        .container {
            width: 100%;
            max-width: 1040px;
            display: grid;
            grid-template-columns: 380px 1fr;
            background: #fff;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 0, 0, .4);
        }

        .header {
            grid-column: 1;
            grid-row: 1;
            position: relative;
            overflow: hidden;
            margin: 0;
            padding: 48px 38px;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(155deg, #1e3a8a, #2563eb 60%, #0ea5e9);
        }
        .header::before, .header::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .10);
        }
        .header::before { width: 240px; height: 240px; top: -80px; right: -80px; }
        .header::after  { width: 180px; height: 180px; bottom: -60px; left: -50px; }
        .header h1 { font-size: 40px; font-weight: 800; margin-bottom: 14px; }
        .header h1::before { content: "🎓"; display: block; font-size: 52px; margin-bottom: 14px; }
        .header p { font-size: 17px; line-height: 1.6; }

        .form-card {
            grid-column: 2;
            grid-row: 1;
            padding: 36px 42px;
            border-radius: 0;
            box-shadow: none;
        }
        .form-card h2 { font-size: 27px; font-weight: 800; }
        .description { border: 0; padding: 0; }

        input, select { height: 46px; background: #f1f5fd; border-color: transparent; transition: .2s; }
        .btn-submit {
            background: linear-gradient(90deg, #2563eb, #0ea5e9);
            box-shadow: 0 10px 22px rgba(37, 99, 235, .35);
            transition: .2s;
        }
        .btn-submit:hover {
            background: linear-gradient(90deg, #1d4ed8, #0284c7);
            transform: translateY(-2px);
        }

        .footer { grid-column: 1 / -1; margin: 0; padding: 13px; background: #f1f5fd; }

        @media (max-width: 850px) {
            .container { max-width: 560px; grid-template-columns: 1fr; }
            .header, .form-card { grid-column: 1; grid-row: auto; }
            .header { padding: 30px 24px; text-align: center; }
            .header h1 { font-size: 30px; }
            .form-card { padding: 26px 20px; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>KursusKu</h1>
        <p>Belajar, daftar, dan kelola kursus dalam satu tempat.</p>
    </div>

    <div class="form-card">

        <h2>Pendaftaran Kursus</h2>

        <p class="description">
            Silakan lengkapi formulir berikut untuk mendaftar kursus.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Pendaftaran belum berhasil!</strong>

                <ul style="padding-left:20px; margin-top:8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('public.registration.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- PILIH COURSE -->
            <div class="form-group">

                <label for="course_id">Pilih Course *</label>

                <select name="course_id" id="course_id" required>

                    <option value="">-- Pilih Kursus --</option>

                    @forelse($courses as $course)

                        <option value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}>

                            {{ $course->name }} -
                            Rp {{ number_format($course->fee, 0, ',', '.') }}

                        </option>

                    @empty

                        <option value="" disabled>
                            Belum ada kursus yang tersedia
                        </option>

                    @endforelse

                </select>

                @error('course_id')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- NAMA -->
            <div class="form-group">

                <label for="name">Nama Lengkap *</label>

                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       maxlength="100"
                       required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- EMAIL -->
            <div class="form-group">

                <label for="email">Email *</label>

                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       maxlength="120"
                       required>

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- NOMOR HP -->
            <div class="form-group">

                <label for="phone">Nomor HP</label>

                <input type="tel"
                       name="phone"
                       id="phone"
                       value="{{ old('phone') }}"
                       placeholder="08xxxxxxxxxx"
                       maxlength="20">

                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- FOTO -->
            <div class="form-group">

                <label for="photo">Foto Participant</label>

                <input type="file"
                       name="photo"
                       id="photo"
                       accept=".jpg,.jpeg,.png,.webp">

                <small style="color:#7890a5;">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>

                @error('photo')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <button type="submit" class="btn-submit">
                Daftar Sekarang
            </button>

        </form>

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke Beranda
        </a>

    </div>

    <div class="footer">
        &copy; {{ date('Y') }} KursusKu. All Rights Reserved.
    </div>

</div>

</body>
</html>