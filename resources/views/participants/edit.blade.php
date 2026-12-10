@extends('layouts.app')

@section('title', 'Edit Peserta')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-pages.css') }}">
@endsection

@section('content')
<div class="ap-page">

    <div class="ap-hero">
        <div class="ap-hero-main">
            <div class="ap-hero-icon"><i class="bi bi-person-gear"></i></div>
            <div>
                <h1 class="ap-title">Edit Peserta</h1>
                <p class="ap-subtitle">Perbarui data {{ $participant->name }}.</p>
            </div>
        </div>
        <a href="{{ route('participants.index') }}" class="ap-btn ap-btn-glass">&larr; Kembali</a>
    </div>

    <div class="ap-card ap-form-card">
        <form method="POST" action="{{ route('participants.update', $participant) }}">
            @csrf
            @method('PUT')

            <div class="ap-field">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $participant->name) }}" required>
                @error('name') <small class="ap-error">{{ $message }}</small> @enderror
            </div>

            <div class="ap-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $participant->email) }}" required>
                @error('email') <small class="ap-error">{{ $message }}</small> @enderror
            </div>

            <div class="ap-field">
                <label for="phone">No. HP</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $participant->phone) }}">
                @error('phone') <small class="ap-error">{{ $message }}</small> @enderror
            </div>

            <div class="ap-form-actions">
                <a href="{{ route('participants.index') }}" class="ap-btn ap-btn-light">Batal</a>
                <button type="submit" class="ap-btn ap-btn-primary"><i class="bi bi-check2-circle"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
