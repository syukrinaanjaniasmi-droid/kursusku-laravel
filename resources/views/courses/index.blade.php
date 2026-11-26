@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')

<style>
    .courses-background {
        min-height: 100vh;
        padding: 25px 0 50px;
        background: linear-gradient(
            135deg,
            #dbeafe 0%,
            #ede9fe 50%,
            #e0f2fe 100%
        );
    }

    .courses-background h1 {
        color: #1e3a8a;
        font-weight: 700;
    }

    .courses-background .card {
        background: #ffffff;
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(30, 58, 138, 0.08);
        overflow: hidden;
    }

    .courses-background .table thead th {
        background: #e0e7ff;
        color: #1e3a8a;
        padding: 15px;
        white-space: nowrap;
    }

    .courses-background .table tbody td {
        padding: 13px;
    }

    .courses-background .btn {
        border-radius: 8px;
        font-weight: 500;
    }

    .courses-background .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
    }

    .courses-background .btn-warning {
        color: #ffffff;
        background: #f59e0b;
        border-color: #f59e0b;
    }

    .courses-background .btn-danger {
        background: #dc2626;
        border-color: #dc2626;
    }

    .courses-background .form-control,
    .courses-background .form-select {
        border-radius: 9px;
        padding: 10px;
    }

    .courses-background .pagination {
        margin-bottom: 0;
    }

    .courses-background .page-link {
        color: #2563eb;
    }

    .courses-background .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    @media (max-width: 768px) {
        .courses-background {
            padding: 15px 0 30px;
        }

        .courses-background .table {
            font-size: 13px;
        }
    }
</style>

<div class="courses-background">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="h3 mb-1">Daftar Kursus</h1>
            <p class="text-muted mb-0">
                Data diambil dari MySQL melalui Eloquent.
            </p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="btn btn-primary">
            + Tambah Kursus
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('courses.index') }}"
                  class="row g-2">
                <div class="col-md-6">
                    <input type="search"
                           id="live-search"
                           name="q"
                           value="{{ $search }}"
                           class="form-control"
                           placeholder="Cari kode atau nama kursus">

                </div>

                <div class="col-md-3">

                    <select id="status-filter"
                            name="status"
                            class="form-select">

                        <option value="">Semua Status</option>

                        <option value="open" @selected($status === 'open')>Open</option>
                        <option value="closed" @selected($status === 'closed')> Closed</option>
                        <option value="draft" @selected($status === 'draft')> Draft </option>
  </select>

                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary">
                        Cari
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- HASIL KURSUS --}}
    <div id="course-results">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Biaya</th>
                                <th>Kuota</th>
                                <th>Mulai</th>
                                <th>Status</th>
                                <th style="min-width: 210px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($courses as $course)
                                <tr>
                                    <td>{{ $course->code }}</td>
                                    <td>{{ $course->name }}</td>
                                    <td>
                                        Rp {{ number_format($course->fee, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $course->quota }}</td>
                                    <td>
                                        {{ $course->start_date?->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        @if ($course->status === 'open')
                                            <span class="badge bg-success">
                                                Open
                                            </span>

                                        @elseif ($course->status === 'closed')
                                            <span class="badge bg-danger">
                                                Closed
                                            </span>

                                        @else
                                            <span class="badge bg-secondary">
                                                Draft
                                            </span>
                                        @endif
                                    </td>

                                    {{-- TOMBOL AKSI --}}
                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a href="{{ route('courses.show', $course) }}"
                                               class="btn btn-sm btn-primary">
                                                Detail
                                            </a>

                                            <a href="{{ route('courses.edit', $course) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('courses.destroy', $course) }}"
                                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus kursus ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7"
                                        class="text-center text-muted py-4">
                                        @if ($search !== '' || $status !== '')
                                            Tidak ada kursus yang sesuai pencarian/filter.
                                        @else
                                            Belum ada data kursus.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- INFORMASI DATA DAN PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <small class="text-muted">
                @if ($courses->total() > 0)
                    Menampilkan
                    {{ $courses->firstItem() }} -
                    {{ $courses->lastItem() }}
                    dari {{ $courses->total() }} kursus
                @else
                    0 kursus
                @endif
            </small>
            <div>
                {{ $courses->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

</div>

{{-- AJAX LIVE SEARCH DAN PAGINATION --}}
<script>
(function () {

    function initCourseAjax() {

        var $ = window.jQuery;
        var searchTimer;

        var indexUrl = @json(route('courses.index'));

        // MEMUAT DATA
        function loadCourses(url, params) {
            $('#course-results').css('opacity', '0.5');
            $.get(url, params)
                .done(function (html) {
                    var fresh = $('<div>')
                        .html(html)
                        .find('#course-results');
                    if (fresh.length) {
                        $('#course-results').replaceWith(fresh);
                    } else {
                        $('#course-results').css('opacity', '1');
                    }
                })
                .fail(function () {
                    console.error('Gagal memuat hasil kursus.');
                    $('#course-results').css('opacity', '1');
                });
        }
        // FILTER
        function currentFilters() {
            return {
                q: $('#live-search').val(),
                status: $('#status-filter').val()
            };
        }

        // LIVE SEARCH
        $(document).on('input', '#live-search', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                loadCourses(indexUrl, currentFilters());
            }, 300);
        });

        // FILTER STATUS
        $(document).on('change', '#status-filter', function () {
            loadCourses(indexUrl, currentFilters());
        });

        // PAGINATION AJAX
        $(document).on(
            'click',
            '#course-results .pagination a',
            function (e) {
                e.preventDefault();
                loadCourses($(this).attr('href'));
            }
        );

    }

    if (window.jQuery) {
        initCourseAjax();
    } else {
        var s = document.createElement('script');
        s.src = 'https://code.jquery.com/jquery-3.7.1.min.js';
        s.onload = initCourseAjax;
        document.head.appendChild(s);
    }

})();
</script>

@endsection