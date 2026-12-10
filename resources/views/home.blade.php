@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/course-card.css') }}">
@endsection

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

                    @if ($course->cover_url)
                        {{-- ADA COVER: icon menimpa batas bawah cover --}}
                        <div class="course-cover">
                            <img src="{{ $course->cover_url }}"
                                 alt="Cover {{ $course->name }}"
                                 loading="lazy">

                            @if ($course->icon_url)
                                <img src="{{ $course->icon_url }}"
                                     alt="Icon {{ $course->name }}"
                                     class="course-icon course-icon-float">
                            @else
                                <span class="course-icon course-icon-float course-icon-fallback">
                                    {{ strtoupper(substr($course->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div class="course-body">
                            <small class="course-code">{{ $course->code }}</small>

                            <h3 class="h5 course-title">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="text-decoration-none text-reset">
                                    {{ $course->name }}
                                </a>
                            </h3>

                            <p class="text-secondary mb-0">
                                {{ \Illuminate\Support\Str::limit($course->description, 110) }}
                            </p>
                        </div>
                    @else
                        {{-- TANPA COVER: icon di samping teks --}}
                        <div class="course-body course-body-row">

                            @if ($course->icon_url)
                                <img src="{{ $course->icon_url }}"
                                     alt="Icon {{ $course->name }}"
                                     class="course-icon">
                            @else
                                <span class="course-icon course-icon-fallback">
                                    {{ strtoupper(substr($course->name, 0, 1)) }}
                                </span>
                            @endif

                            <div>
                                <small class="course-code">{{ $course->code }}</small>

                                <h3 class="h5 course-title">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-decoration-none text-reset">
                                        {{ $course->name }}
                                    </a>
                                </h3>

                                <p class="text-secondary mb-0">
                                    {{ \Illuminate\Support\Str::limit($course->description, 110) }}
                                </p>
                            </div>

                        </div>
                    @endif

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
