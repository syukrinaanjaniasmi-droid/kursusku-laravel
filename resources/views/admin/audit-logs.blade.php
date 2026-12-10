
@extends('layouts.app')

@section('title', 'Audit Log')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-pages.css') }}">
@endsection

@section('content')
<div class="ap-page">

    {{-- HEADER --}}
    <div class="ap-hero">
        <div class="ap-hero-main">
            <div class="ap-hero-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>
                <h1 class="ap-title">Audit Log Aktivitas</h1>
                <p class="ap-subtitle">
                    Riwayat CREATE, UPDATE, dan DELETE oleh admin dan operator.
                </p>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="ap-btn ap-btn-glass">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </div>

    {{-- STATISTIK --}}
    <div class="ap-stats">

        <div class="ap-stat" style="--c:#0754c9">
            <div class="ap-stat-icon">
                <i class="bi bi-list-check"></i>
            </div>
            <div>
                <div class="ap-stat-label">Total Aktivitas</div>
                <div class="ap-stat-value">{{ $stats['total'] }}</div>
            </div>
        </div>

        <div class="ap-stat" style="--c:#16a34a">
            <div class="ap-stat-icon">
                <i class="bi bi-plus-circle"></i>
            </div>
            <div>
                <div class="ap-stat-label">Create</div>
                <div class="ap-stat-value">{{ $stats['create'] }}</div>
            </div>
        </div>

        <div class="ap-stat" style="--c:#f59e0b">
            <div class="ap-stat-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <div class="ap-stat-label">Update</div>
                <div class="ap-stat-value">{{ $stats['update'] }}</div>
            </div>
        </div>

        <div class="ap-stat" style="--c:#ef4444">
            <div class="ap-stat-icon">
                <i class="bi bi-trash3"></i>
            </div>
            <div>
                <div class="ap-stat-label">Delete</div>
                <div class="ap-stat-value">{{ $stats['delete'] }}</div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="ap-card">
        <form method="GET"
              action="{{ route('admin.audit-logs') }}"
              class="ap-filter">

            {{-- Nama User --}}
            <div>
                <label for="actor">Nama User</label>
                <input
                    type="text"
                    id="actor"
                    name="actor"
                    placeholder="Cari nama"
                    value="{{ request('actor') }}">
            </div>

            {{-- Role --}}
            <div>
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="">Semua</option>

                    @foreach ($roles as $r)
                        <option
                            value="{{ $r }}"
                            @selected(request('role') === $r)>
                            {{ ucfirst($r) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Aksi --}}
            <div>
                <label for="action">Aksi</label>
                <select id="action" name="action">
                    <option value="">Semua</option>

                    @foreach ($actions as $a)
                        @if (in_array(strtoupper($a), ['CREATE', 'UPDATE', 'DELETE']))
                            <option
                                value="{{ $a }}"
                                @selected(request('action') === $a)>
                                {{ $a }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            {{-- Modul --}}
            <div>
                <label for="model">Modul</label>
                <select id="model" name="model">
                    <option value="">Semua</option>

                    @foreach ($models as $m)
                        <option
                            value="{{ $m }}"
                            @selected(request('model') === $m)>
                            {{ $m }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal Awal --}}
            <div>
                <label for="from">Dari Tanggal</label>
                <input
                    type="date"
                    id="from"
                    name="from"
                    value="{{ request('from') }}">
            </div>

            {{-- Tanggal Akhir --}}
            <div>
                <label for="to">Sampai Tanggal</label>
                <input
                    type="date"
                    id="to"
                    name="to"
                    value="{{ request('to') }}">
            </div>

            {{-- Tombol --}}
            <div class="ap-filter-actions">
                <button type="submit" class="ap-btn ap-btn-primary">
                    <i class="bi bi-funnel"></i> Filter
                </button>

                <a href="{{ route('admin.audit-logs') }}"
                   class="ap-btn ap-btn-light">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- TABEL AUDIT LOG --}}
    <div class="ap-card">

        <div class="ap-table-wrap">
            <table class="ap-table">

                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Record ID</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($logs as $log)

                        {{-- Hanya CREATE, UPDATE, DELETE --}}
                        @if (in_array(strtoupper($log->action), ['CREATE', 'UPDATE', 'DELETE']))

                            <tr>
                                {{-- Waktu --}}
                                <td class="ap-nowrap">
                                    <div class="ap-time-date">
                                        {{ $log->created_at->format('d/m/Y') }}
                                    </div>

                                    <div class="ap-time-hour">
                                        {{ $log->created_at->format('H:i') }}
                                    </div>
                                </td>

                                {{-- User --}}
                                <td>
                                    <strong>{{ $log->actor ?? '-' }}</strong>
                                </td>

                                {{-- Role --}}
                                <td>
                                    <span class="ap-badge ap-role-{{ $log->role }}">
                                        {{ $log->role ?? '-' }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    <span class="ap-badge ap-badge-{{ strtolower($log->action) }}">
                                        {{ strtoupper($log->action) }}
                                    </span>
                                </td>

                                {{-- Modul --}}
                                <td>
                                    {{ $log->model_type ?? '-' }}
                                </td>

                                {{-- Record ID --}}
                                <td>
                                    {{ $log->model_id ?? '-' }}
                                </td>

                                {{-- Deskripsi --}}
                                <td>
                                    {{ $log->description ?? '-' }}
                                </td>

                                {{-- IP Address --}}
                                <td class="ap-nowrap">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                {{-- Detail --}}
                                <td>
                                    @if ($log->old_values || $log->new_values)

                                        <details class="ap-details">
                                            <summary>Lihat</summary>

                                            @if ($log->old_values)
                                                <span class="ap-old">Sebelum</span>

                                                <pre>{{ json_encode(
                                                    $log->old_values,
                                                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                                                ) }}</pre>
                                            @endif

                                            @if ($log->new_values)
                                                <span class="ap-new">Sesudah</span>

                                                <pre>{{ json_encode(
                                                    $log->new_values,
                                                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                                                ) }}</pre>
                                            @endif
                                        </details>

                                    @else
                                        -
                                    @endif
                                </td>

                            </tr>

                        @endif

                    @empty
                        <tr>
                            <td colspan="9" class="ap-empty">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="ap-pagination">
            {{ $logs->links() }}
        </div>

    </div>

</div>
@endsection
