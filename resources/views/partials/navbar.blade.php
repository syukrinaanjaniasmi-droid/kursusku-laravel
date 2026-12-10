<style>
    .navbar-kursus {
        background: linear-gradient(100deg, #123b88, #0754c9);
        min-height: 78px;
        padding: 10px 0;
        box-shadow: 0 3px 12px rgba(0,0,0,0.15);
    }

    .navbar-kursus .navbar-brand {
        color: white !important;
        font-size: 25px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 9px;
        white-space: nowrap;
        margin-right: auto;
        transition: none !important;
    }

    .navbar-kursus .navbar-brand i {
        font-size: 27px;
    }

    .navbar-kursus .navbar-collapse {
        justify-content: flex-end;
    }

    .navbar-kursus .navbar-nav {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
        margin-left: auto;
    }

    /* SEMUA TOMBOL NAVIGASI */
    .navbar-kursus .nav-link {
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 9px 10px !important;
        white-space: nowrap;
        border-radius: 7px;
        border: none;
        transition: none !important;
        transform: none !important;
        box-shadow: none;
        cursor: pointer;
    }

    .navbar-kursus .nav-link i {
        font-size: 16px;
    }

    /* Efek ketika kursor diarahkan */
    .navbar-kursus .nav-link:hover {
        background: rgba(255,255,255,0.15);
        color: #ffffff !important;
        transform: none !important;
    }

    /* Efek kotak saat tombol ditekan */
    .navbar-kursus .nav-link:active {
        background: rgba(0,0,0,0.25) !important;
        color: #ffffff !important;
        transform: none !important;
        box-shadow: inset 0 3px 5px rgba(0,0,0,0.30) !important;
    }

    /* Tombol halaman yang sedang dibuka */
    .navbar-kursus .nav-link.active {
        background: rgba(255,255,255,0.13);
    }

    /* Tombol Logout */
    .navbar-kursus form {
        margin: 0;
    }

    .navbar-kursus button.nav-link {
        background: transparent;
        font-family: inherit;
    }

    /* Tombol menu responsive */
    .navbar-kursus .navbar-toggler {
        transition: none !important;
        transform: none !important;
    }

    .navbar-kursus .navbar-toggler:active {
        transform: none !important;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.3);
    }

    @media (max-width: 991px) {
        .navbar-kursus .navbar-nav {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
            margin-left: 0;
            padding-top: 12px;
        }

        .navbar-kursus .navbar-collapse {
            justify-content: flex-start;
        }

        .navbar-kursus .nav-link {
            width: 100%;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-kursus">
    <div class="container">

        {{-- LOGO KURSUSKU --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-book-half"></i>
            KursusKu
        </a>

        {{-- MENU RESPONSIVE --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav">

                {{-- BERANDA --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        <i class="bi bi-house-door"></i>
                        Beranda
                    </a>
                </li>

                {{-- PENDAFTARAN (halaman publik /registrasi) --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.registration.*') ? 'active' : '' }}"
                       href="{{ route('public.registration.create') }}">
                        <i class="bi bi-person-plus"></i>
                        Pendaftaran
                    </a>
                </li>

                {{-- COURSE --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                       href="{{ route('courses.index') }}">
                        <i class="bi bi-book"></i>
                        Kursus
                    </a>
                </li>

                {{-- JIKA SUDAH LOGIN --}}
                @auth

                    {{-- ENROLLMENT (khusus admin/operator yang login) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}"
                           href="{{ route('enrollments.index') }}">
                            <i class="bi bi-clipboard-check"></i>
                            Laporan
                        </a>
                    </li>


                    {{-- PESERTA --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('participants.*') ? 'active' : '' }}"
                           href="{{ route('participants.index') }}">
                            <i class="bi bi-people"></i>
                            Peserta
                        </a>
                    </li>

                    {{-- AUDIT LOG (khusus admin) --}}
                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}"
                               href="{{ route('admin.audit-logs') }}">
                                <i class="bi bi-journal-text"></i>
                                Audit Log
                            </a>
                        </li>
                    @endif

                    {{-- DASHBOARD --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>
                    </li>

                    {{-- PROFIL SAYA --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                           href="{{ route('profile') }}">
                            <i class="bi bi-person-circle"></i>
                            Profil Saya
                        </a>
                    </li>

                    {{-- LABEL ROLE --}}
                    <li class="nav-item">
                        <span class="badge rounded-pill {{ auth()->user()->role === 'admin' ? 'bg-warning text-dark' : 'bg-primary' }}">
                            {{ strtoupper(auth()->user()->role) }}
                        </span>
                    </li>

                    {{-- LOGOUT --}}
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="nav-link btn border-0">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </button>
                        </form>
                    </li>

                @else

                    {{-- JIKA BELUM LOGIN --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                           href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </a>
                    </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>