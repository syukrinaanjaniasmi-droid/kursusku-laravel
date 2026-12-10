@extends('layouts.app')

@section('title', $course->name)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/course-detail.css') }}">
@endsection

@section('content')
@php
    $taken     = $course->enrollments_count ?? 0;
    $remaining = max($course->quota - $taken, 0);
    $percent   = $course->quota > 0 ? min(round($taken / $course->quota * 100), 100) : 0;
    $isFull    = $remaining === 0;
    $isStaff   = auth()->check() && in_array(auth()->user()->role, ['admin', 'operator']);

    $statusLabel = match ($course->status) {
        'open'   => 'Dibuka',
        'closed' => 'Ditutup',
        default  => 'Draft',
    };
@endphp

<div class="cd-page">

    {{-- ===== HEADER: icon + judul (tidak menumpuk cover) ===== --}}
    <div class="cd-header">
        @if ($course->icon_url)
            <img src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}" class="cd-icon">
        @else
            <div class="cd-icon cd-icon-fallback"><i class="bi bi-mortarboard-fill"></i></div>
        @endif

        <div class="cd-header-text">
            <div class="cd-badges">
                <span class="cd-pill"><i class="bi bi-upc-scan"></i> {{ $course->code }}</span>
                <span class="cd-pill cd-pill-{{ $course->status }}">{{ $statusLabel }}</span>
            </div>
            <h1 class="cd-title">{{ $course->name }}</h1>
        </div>
    </div>

    {{-- ===== COVER: ukuran penuh, tidak dipotong ===== --}}
    @if ($course->cover_url)
        <figure class="cd-cover">
            <img src="{{ $course->cover_url }}" alt="Cover {{ $course->name }}">
        </figure>
    @endif

    <div class="cd-layout">

        {{-- ===== KOLOM KIRI ===== --}}
        <div>
            <div class="cd-card">
                <h2 class="cd-section-title"><i class="bi bi-card-text"></i> Tentang Kursus</h2>
                @if ($course->description)
                    <p class="cd-desc">{{ $course->description }}</p>
                @else
                    <p class="cd-desc cd-desc-empty">Deskripsi kursus belum ditambahkan.</p>
                @endif
            </div>

            @if ($course->video_url)
                <div class="cd-card">
                    <h2 class="cd-section-title"><i class="bi bi-play-circle"></i> Video Pengantar</h2>
                    <video src="{{ $course->video_url }}" controls preload="metadata" class="cd-video"></video>
                </div>
            @endif
        </div>

        {{-- ===== SIDEBAR ===== --}}
        <aside class="cd-side">
            <div class="cd-card">
                <div class="cd-price-label">Biaya Kursus</div>
                <div class="cd-price">
                    {{ $course->fee > 0 ? 'Rp ' . number_format($course->fee, 0, ',', '.') : 'Gratis' }}
                </div>

                <ul class="cd-info-list">
                    <li>
                        <i class="bi bi-calendar-event"></i>
                        <div>
                            <small>Tanggal mulai</small>
                            <strong>{{ $course->start_date?->translatedFormat('d F Y') ?? '-' }}</strong>
                        </div>
                    </li>
                    <li>
                        <i class="bi bi-people"></i>
                        <div>
                            <small>Peserta terdaftar</small>
                            <strong>{{ $taken }} peserta</strong>
                        </div>
                    </li>
                </ul>

                <div class="cd-quota">
                    <div class="cd-quota-head">
                        <span>Kuota terisi</span>
                        <span>{{ $taken }} / {{ $course->quota }}</span>
                    </div>
                    <div class="cd-bar {{ $isFull ? 'is-full' : '' }}">
                        <span style="width: {{ $percent }}%"></span>
                    </div>
                    <small style="color:#64748b">
                        {{ $isFull ? 'Kuota sudah penuh.' : 'Tersisa ' . $remaining . ' kursi.' }}
                    </small>
                </div>

                {{-- Tombol daftar --}}
                @if ($course->status === 'open' && ! $isFull)
                    <a href="{{ route('public.registration.create') }}" class="cd-btn cd-btn-primary">
                        <i class="bi bi-person-plus"></i> Daftar Sekarang
                    </a>
                @else
                    <span class="cd-btn cd-btn-disabled">
                        <i class="bi bi-lock"></i> Pendaftaran Tidak Tersedia
                    </span>
                @endif

                {{-- Tombol khusus admin/operator --}}
                @if ($isStaff)
                    <a href="{{ route('courses.edit', $course) }}" class="cd-btn cd-btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit Kursus
                    </a>
                @endif

                <a href="{{ route('courses.index') }}" class="cd-btn cd-btn-light">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar Kursus
                </a>
            </div>
        </aside>

    </div>
</div>
@endsection
