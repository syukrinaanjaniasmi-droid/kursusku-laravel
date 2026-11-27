@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')

<style>
    .dash-welcome {
        background: linear-gradient(135deg, #142b59, #2563eb 70%, #38bdf8);
        color: white;
        border-radius: 20px;
        padding: 28px 30px;
        box-shadow: 0 10px 28px rgba(30, 70, 140, 0.20);
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }
    .dash-avatar {
        width: 76px;
        height: 76px;
        min-width: 76px;
        border-radius: 50%;
        background: white;
        color: #2563eb;
        font-size: 32px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid rgba(255,255,255,0.4);
    }
    .dash-welcome h2 { font-weight: 800; margin-bottom: 4px; }
    .dash-welcome p { margin: 0; color: #dbeafe; }
    .dash-badge {
        display: inline-block;
        background: rgba(255,255,255,0.18);
        padding: 4px 14px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .dash-card {
        background: white;
        border: 1px solid #dce7fa;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 14px rgba(30, 70, 140, 0.08);
        height: 100%;
    }
    .dash-card h5 {
        color: #142b59;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .dash-info {
        display: flex;
        align-items: center;
        gap: 13px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 13px 15px;
        margin-bottom: 12px;
    }
    .dash-info:last-child { margin-bottom: 0; }
    .dash-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 11px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 19px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .dash-info small { display: block; color: #64748b; }
    .dash-info strong { color: #1e293b; overflow-wrap: anywhere; }


    @media (max-width: 576px) {
        .dash-welcome { flex-direction: column; text-align: center; padding: 22px; }
    }
</style>

<!-- WELCOME -->
<div class="dash-welcome">
    <div class="dash-avatar">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>
    <div>
        <span class="dash-badge">
            <i class="bi bi-check-circle-fill"></i> Berhasil Login
        </span>
        <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
        <p>Senang melihat Anda kembali di KursusKu. Yuk, lanjutkan belajar hari ini.</p>
    </div>
</div>

<div class="row g-4">

    <!-- INFORMASI AKUN -->
    <div class="col-12">
        <div class="dash-card">
            <h5><i class="bi bi-person-vcard"></i> Informasi Akun</h5>

            <div class="dash-info">
                <div class="dash-icon"><i class="bi bi-person"></i></div>
                <div>
                    <small>Nama</small>
                    <strong>{{ Auth::user()->name }}</strong>
                </div>
            </div>

            <div class="dash-info">
                <div class="dash-icon"><i class="bi bi-envelope"></i></div>
                <div>
                    <small>Email</small>
                    <strong>{{ Auth::user()->email }}</strong>
                </div>
            </div>

            <a href="{{ route('profile') }}" class="btn btn-primary mt-3">
                <i class="bi bi-person-circle"></i> Lihat Profil Saya
            </a>
        </div>
    </div>

</div>

@endsection