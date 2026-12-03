
@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
@php
    $role = auth()->user()->role;
    $isAdmin = $role === 'admin';
    $initial = strtoupper(substr(Auth::user()->name, 0, 1));
@endphp

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* DASAR DASHBOARD */
.dx {
    --dark: #142b59;
    --main: #2563eb;
    --light: #60a5fa;
    --soft: #eff6ff;
    --line: #e2e8f0;
    --text: #1e293b;
    --muted: #64748b;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--text);
    max-width: 1250px;
    margin: 0 auto;
    padding: 10px 10px 40px;
}
.dx * {
    box-sizing: border-box;
}
.dx.operator {
    --dark: #075985;
    --main: #0284c7;
    --light: #38bdf8;
    --soft: #f0f9ff;
}

/* HEADER SELAMAT DATANG */
.dx-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 38px;
    min-height: 205px;
    border-radius: 24px;
    color: white;
    background: linear-gradient(120deg,var(--dark),var(--main),var(--light));
    box-shadow: 0 10px 28px rgba(37,99,235,.16);
}
.dx-hero::before,
.dx-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.10);
    pointer-events: none;
}
.dx-hero::before {
    width: 270px;
    height: 270px;
    right: -70px;
    top: -120px;
}
.dx-hero::after {
    width: 170px;
    height: 170px;
    right: 180px;
    bottom: -110px;
}
.dx-avatar {
    position: relative;
    z-index: 1;
    width: 88px;
    height: 88px;
    flex: 0 0 88px;
    display: grid;
    place-items: center;
    border-radius: 23px;
    background: white;
    color: var(--main);
    font-size: 36px;
    font-weight: 800;
    box-shadow: 0 8px 20px rgba(0,0,0,.16);
}
.dx-hero-text {
    position: relative;
    z-index: 1;
    min-width: 0;
}
.dx-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 13px;
    margin: 0 6px 12px 0;
    border-radius: 30px;
    background: rgba(255,255,255,.18);
    font-size: 12px;
    font-weight: 600;
}
.dx-hero h1 {
    margin: 0 0 9px;
    font-size: 27px;
    font-weight: 800;
}
.dx-hero p {
    margin: 0;
    font-size: 13px;
    line-height: 1.7;
    opacity: .9;
}

/* STATISTIK */
.dx-stats {
    position: relative;
    z-index: 2;
    margin: -35px 22px 0;
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 15px;
}
.dx-stat {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 19px;
    background: white;
    border: 1px solid var(--line);
    border-radius: 17px;
    box-shadow: 0 7px 20px rgba(15,23,42,.07);
    transition: .2s;
}
.dx-stat:hover {
    transform: translateY(-4px);
}
.dx-stat-icon {
    width: 47px;
    height: 47px;
    flex: 0 0 47px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: var(--soft);
    color: var(--main);
    font-size: 21px;
}
.dx-stat .num {
    color: var(--dark);
    font-size: 25px;
    font-weight: 800;
    line-height: 1.2;
}
.dx-stat .lbl {
    margin-top: 5px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.5;
}

/* GRID KONTEN */
.dx-grid {
    display: grid;
    grid-template-columns: 340px minmax(0,1fr);
    gap: 22px;
    margin-top: 28px;
    align-items: start;
}
.dx-box {
    min-width: 0;
    padding: 26px;
    background: white;
    border: 1px solid var(--line);
    border-radius: 20px;
    box-shadow: 0 5px 18px rgba(15,23,42,.04);
}
.dx-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 23px;
    color: var(--dark);
    font-size: 17px;
    font-weight: 800;
}
.dx-title i {
    color: var(--main);
    font-size: 20px;
}

/* PROFIL PENGGUNA */
.dx-profile {
    text-align: center;
    background: linear-gradient(180deg,#ffffff,#f8fbff);
}
.dx-profile .dx-title {
    justify-content: flex-start;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--line);
}
.dx-profile .big {
    width: 100px;
    height: 100px;
    margin: 5px auto 15px;
    display: grid;
    place-items: center;
    border-radius: 25px;
    background: linear-gradient(135deg,var(--dark),var(--main),var(--light));
    color: white;
    font-size: 40px;
    font-weight: 800;
    box-shadow: 0 8px 20px rgba(37,99,235,.18);
}
.dx-profile .name {
    color: var(--dark);
    font-size: 19px;
    font-weight: 800;
    overflow-wrap: anywhere;
}
.dx-role {
    display: inline-block;
    margin-top: 9px;
    padding: 7px 18px;
    border-radius: 30px;
    background: var(--soft);
    color: var(--main);
    font-size: 12px;
    font-weight: 800;
}
.dx-rows {
    margin-top: 24px;
    text-align: left;
}
.dx-row {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px 0;
    border-top: 1px solid var(--line);
}
.dx-row i {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: var(--soft);
    color: var(--main);
    font-size: 19px;
}
.dx-row small {
    display: block;
    margin-bottom: 5px;
    color: var(--muted);
    font-size: 11px;
}
.dx-row span {
    display: block;
    color: var(--text);
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

/* TOMBOL PROFIL */
.dx-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    width: 100%;
    margin-top: 20px;
    padding: 13px;
    border-radius: 12px;
    background: linear-gradient(120deg,var(--dark),var(--main));
    color: white;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}
.dx-btn:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(37,99,235,.2);
}

/* HAK AKSES */
.dx-access {
    background: linear-gradient(180deg,#ffffff,#f8fbff);
}
.dx-access-desc {
    color: var(--muted);
    font-size: 13px;
    margin: -12px 0 22px;
    line-height: 1.7;
}
.dx-perms {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 13px;
}
.dx-perm {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    border: 1px solid #bbf7d0;
    border-radius: 13px;
    background: #f0fdf4;
    color: #047857;
    font-size: 13px;
    font-weight: 700;
}
.dx-perm.no {
    background: #fff1f2;
    color: #be123c;
    border-color: #fecdd3;
}

/* RESPONSIVE */
@media(max-width:1000px) {
    .dx-stats {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
    .dx-grid {
        grid-template-columns: 290px minmax(0,1fr);
    }
}
@media(max-width:750px) {
    .dx-grid {
        grid-template-columns: 1fr;
    }
}
@media(max-width:576px) {
    .dx-hero {
        flex-direction: column;
        text-align: center;
        padding: 28px 20px 55px;
    }
    .dx-hero h1 {
        font-size: 22px;
    }
    .dx-stats {
        margin: -22px 8px 0;
    }
    .dx-stat {
        padding: 15px;
    }
    .dx-box {
        padding: 21px;
    }
    .dx-perms {
        grid-template-columns: 1fr;
    }
}
@media(max-width:400px) {
    .dx-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="dx {{ $isAdmin ? '' : 'operator' }}">

    <!-- HEADER SELAMAT DATANG -->
    <section class="dx-hero">
        <div class="dx-avatar">{{ $initial }}</div>
        <div class="dx-hero-text">
            <span class="dx-chip">
                <i class="bi bi-check-circle-fill"></i>
                Berhasil Login
            </span>
            <span class="dx-chip">
                <i class="bi bi-shield-check"></i>
                {{ $isAdmin ? 'Tampilan Admin' : 'Tampilan Operator' }}
            </span>
            <h1>Selamat datang, {{ Auth::user()->name }}!</h1>
            <p>
                @if ($isAdmin)
                    Anda memiliki akses penuh: mengelola kursus dan data enrollment.
                @else
                    Anda bertugas mengelola data enrollment. Pengelolaan kursus hanya untuk admin.
                @endif
            </p>
        </div>
    </section>

    <!-- STATISTIK -->
    <section class="dx-stats">
        @if ($isAdmin)
            <div class="dx-stat">
                <div class="dx-stat-icon"><i class="bi bi-journal-bookmark"></i></div>
                <div>
                    <div class="num">{{ $totalCourses }}</div>
                    <div class="lbl">Total kursus</div>
                </div>
            </div>
            <div class="dx-stat">
                <div class="dx-stat-icon"><i class="bi bi-unlock"></i></div>
                <div>
                    <div class="num">{{ $openCourses }}</div>
                    <div class="lbl">Kursus open</div>
                </div>
            </div>
            <div class="dx-stat">
                <div class="dx-stat-icon"><i class="bi bi-people"></i></div>
                <div>
                    <div class="num">{{ $totalParticipants }}</div>
                    <div class="lbl">Participant</div>
                </div>
            </div>
            <div class="dx-stat">
                <div class="dx-stat-icon"><i class="bi bi-clipboard-check"></i></div>
                <div>
                    <div class="num">{{ $totalEnrollments }}</div>
                    <div class="lbl">Total enrollment</div>
                </div>
            </div>
        @else
            <div class="dx-stat">
                <div class="dx-stat-icon"><i class="bi bi-clipboard-check"></i></div>
                <div>
                    <div class="num">{{ $totalEnrollments }}</div>
                    <div class="lbl">Total enrollment</div>
                </div>
            </div>
            <div class="dx-stat">
                <div class="dx-stat-icon"><i class="bi bi-people"></i></div>
                <div>
                    <div class="num">{{ $totalParticipants }}</div>
                    <div class="lbl">Participant</div>
                </div>
            </div>
            <div class="dx-stat">
                <div class="dx-stat-icon"><i class="bi bi-unlock"></i></div>
                <div>
                    <div class="num">{{ $openCourses }}</div>
                    <div class="lbl">Kursus open (bisa didaftari)</div>
                </div>
            </div>
        @endif
    </section>

    <!-- KONTEN DASHBOARD -->
    <div class="dx-grid">

        <!-- PROFIL PENGGUNA -->
        <aside class="dx-box dx-profile">
            <h5 class="dx-title">
                <i class="bi bi-person-circle"></i>
                Profil Pengguna
            </h5>
            <div class="big">{{ $initial }}</div>
            <div class="name">{{ Auth::user()->name }}</div>
            <span class="dx-role">{{ ucfirst($role) }}</span>
            <div class="dx-rows">
                <div class="dx-row">
                    <i class="bi bi-person"></i>
                    <div>
                        <small>Nama Lengkap</small>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                </div>
                <div class="dx-row">
                    <i class="bi bi-envelope"></i>
                    <div>
                        <small>Alamat Email</small>
                        <span>{{ Auth::user()->email }}</span>
                    </div>
                </div>
                <div class="dx-row">
                    <i class="bi bi-shield-lock"></i>
                    <div>
                        <small>Hak Pengguna</small>
                        <span>{{ ucfirst($role) }}</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('profile') }}" class="dx-btn">
                <i class="bi bi-person-vcard"></i>
                Lihat Profil Saya
            </a>
        </aside>

        <!-- HAK AKSES -->
        <section class="dx-box dx-access">
            <h5 class="dx-title">
                <i class="bi bi-shield-check"></i>
                Hak Akses Anda
            </h5>
            <p class="dx-access-desc">
                Berikut adalah daftar fitur yang dapat Anda akses berdasarkan peran akun Anda di KursusKu.
            </p>
            <div class="dx-perms">
                <span class="dx-perm">✓ Lihat kursus</span>
                <span class="dx-perm">✓ Lihat enrollment</span>
                <span class="dx-perm">✓ Tambah enrollment</span>
                <span class="dx-perm {{ $isAdmin ? '' : 'no' }}">
                    {{ $isAdmin ? '✓' : '✕' }} Tambah kursus
                </span>
                <span class="dx-perm {{ $isAdmin ? '' : 'no' }}">
                    {{ $isAdmin ? '✓' : '✕' }} Edit kursus
                </span>
                <span class="dx-perm {{ $isAdmin ? '' : 'no' }}">
                    {{ $isAdmin ? '✓' : '✕' }} Hapus kursus
                </span>
            </div>
        </section>

    </div>
</div>
@endsection
