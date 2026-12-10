@extends('layouts.app')

@section('title', 'Edit Kursus')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/course-form.css') }}">
@endsection

@section('content')
<div class="cf-page">

    <div class="cf-hero">
        <div class="cf-hero-main">
            <div class="cf-hero-icon"><i class="bi bi-pencil-square"></i></div>
            <div>
                <h1 class="cf-title">Edit Kursus</h1>
                <p class="cf-subtitle">Perbarui informasi, cover, icon, dan video {{ $course->name }}.</p>
            </div>
        </div>
        <a href="{{ route('courses.show', $course) }}" class="cf-back">&larr; Kembali</a>
    </div>

    @include('courses._form', [
        'course'      => $course,
        'action'      => route('courses.update', $course),
        'method'      => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</div>
@endsection
