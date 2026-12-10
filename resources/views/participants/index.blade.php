@extends('layouts.app')

@section('title', 'Data Peserta')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-pages.css') }}">
@endsection

@section('content')
<div class="ap-page">

    <div class="ap-hero">
        <div class="ap-hero-main">
            <div class="ap-hero-icon"><i class="bi bi-people"></i></div>
            <div>
                <h1 class="ap-title">Data Peserta</h1>
                <p class="ap-subtitle">{{ $participants->total() }} peserta terdaftar di KursusKu.</p>
            </div>
        </div>
    </div>

    {{-- PENCARIAN --}}
    <div class="ap-card">
        <form method="GET" action="{{ route('participants.index') }}" class="ap-search">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email">
            <button type="submit" class="ap-btn ap-btn-primary"><i class="bi bi-search"></i> Cari</button>
            @if ($q !== '')
                <a href="{{ route('participants.index') }}" class="ap-btn ap-btn-light">Reset</a>
            @endif
        </form>
    </div>

    {{-- TABEL --}}
    <div class="ap-card">
        <div class="ap-table-wrap">
            <table class="ap-table">
                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>No. HP</th>
                        <th>Pendaftaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($participants as $p)
                    <tr>
                        <td>
                            <div class="ap-user">
                                @if ($p->photo)
                                    <img src="{{ Storage::url($p->photo) }}" alt="Foto {{ $p->name }}" class="ap-avatar">
                                @else
                                    <span class="ap-avatar">{{ strtoupper(substr($p->name, 0, 1)) }}</span>
                                @endif
                                <div>
                                    <div class="ap-user-name">{{ $p->name }}</div>
                                    <div class="ap-user-email">{{ $p->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $p->phone ?? '-' }}</td>
                        <td><span class="ap-badge ap-badge-login">{{ $p->enrollments_count }} kursus</span></td>
                        <td>
                            <div class="ap-actions">
                                <a href="{{ route('participants.edit', $p) }}" class="ap-btn ap-btn-warning ap-btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                @if (auth()->user()->role === 'admin')
                                    <form method="POST" action="{{ route('participants.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus peserta ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ap-btn ap-btn-danger ap-btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="ap-empty">Belum ada peserta.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="ap-pagination">
            {{ $participants->links() }}
        </div>
    </div>
</div>
@endsection
