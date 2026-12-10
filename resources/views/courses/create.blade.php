@extends('layouts.app')

@section('title', 'Tambah Kursus')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/course-form.css') }}">
@endsection

@section('content')
<div class="cf-page">

    <div class="cf-hero">
        <div class="cf-hero-main">
            <div class="cf-hero-icon"><i class="bi bi-plus-circle"></i></div>
            <div>
                <h1 class="cf-title">Tambah Kursus</h1>
                <p class="cf-subtitle">Isi data kursus baru beserta cover, icon, dan video.</p>
            </div>
        </div>
        <a href="{{ route('courses.index') }}" class="cf-back">&larr; Kembali</a>
    </div>

    @include('courses._form', [
        'course'      => null,
        'action'      => route('courses.store'),
        'method'      => 'POST',
        'submitLabel' => 'Simpan Kursus',
    ])
</div>
@endsection
