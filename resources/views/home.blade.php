@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')

<section class="hero-section">
    <div class="row align-items-center g-3">

        <div class="col-lg-9">

            <span class="hero-badge mb-2">
                Kursus teknologi untuk mahasiswa
            </span>

            <h1 class="display-5 fw-bold mb-2">
                Bangun kemampuan web dari PHP sampai Laravel.
            </h1>

            <p class="lead text-secondary mb-3">
                KursusKu menyediakan latihan terarah untuk pemula.
                Pilih kursus, pelajari materi, dan kembangkan
                keterampilan pemrograman web secara bertahap.
            </p>

            <div class="d-flex flex-wrap gap-2">

                {{-- PENDAFTARAN VISITOR --}}
                <a href="{{ route('public.registration.create') }}"
                   class="btn btn-primary">
                    Daftar Kursus
                </a>

                {{-- MELIHAT DAFTAR KURSUS --}}
                <a href="{{ route('courses.index') }}"
                   class="btn btn-outline-primary">
                    Lihat Daftar Kursus
                </a>

            </div>

        </div>

        <div class="col-lg-3 hero-image-container">

            <div class="hero-image-box">
                <img
                    src="{{ asset('images/hero-kursus.jpg') }}"
                    alt="Ilustrasi kelas KursusKu"
                    class="hero-image"
                >
            </div>

        </div>

    </div>
</section>

{{-- PROGRAM KURSUS --}}
<section class="course-section">

    <div class="section-head">

        <h2 class="fw-bold mb-0">
            Program Belajar Unggulan
        </h2>

        <a href="{{ route('courses.index') }}"
           class="btn btn-sm btn-outline-primary">
            Lihat Semua Kursus
        </a>

    </div>

    <div class="row g-4">

        @forelse ($featured as $course)

            <div class="col-12 col-md-6">

                <article class="card course-card h-100">

                    <div class="card-body">

                        <small class="course-code">
                            {{ $course['code'] }}
                        </small>

                        <h3 class="h5 course-title">
                            {{ $course['name'] }}
                        </h3>

                        <p class="text-secondary mb-0">
                            {{ $course['description'] }}
                        </p>

                    </div>

                </article>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info">
                    Belum ada program kursus yang tersedia.
                </div>

            </div>

        @endforelse

    </div>

</section>

@endsection
