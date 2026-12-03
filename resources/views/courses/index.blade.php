@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')

<style>
    .courses-background {
        min-height: 100vh;
        padding: 25px 0 50px;
        background: linear-gradient(135deg, #dbeafe 0%, #ede9fe 50%, #e0f2fe 100%);
    }
    .courses-background h1 { color: #1e3a8a; font-weight: 700; }

    .courses-background .card {
        background: #fff;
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
    .courses-background .table tbody td { padding: 13px; }

    .courses-background .btn { border-radius: 8px; font-weight: 500; }
    .courses-background .btn-primary { background: #2563eb; border-color: #2563eb; }
    .courses-background .btn-warning { color: #fff; background: #f59e0b; border-color: #f59e0b; }
    .courses-background .btn-danger { background: #dc2626; border-color: #dc2626; }

    .courses-background .form-control,
    .courses-background .form-select { border-radius: 9px; padding: 10px; }

    .courses-background .pagination { margin-bottom: 0; }
    .courses-background .page-link { color: #2563eb; }
    .courses-background .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    @media (max-width: 768px) {
        .courses-background { padding: 15px 0 30px; }
        .courses-background .table { font-size: 13px; }
    }
</style>

<div class="courses-background">
    <div class="container py-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h1 class="h3 mb-1">Daftar Kursus</h1>
                <p class="text-muted mb-0">Data diambil dari MySQL melalui Eloquent.</p>
            </div>

            {{-- Tombol Tambah Kursus: hanya untuk ADMIN --}}
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('courses.create') }}" class="btn btn-primary">
                        + Tambah Kursus
                    </a>
                @endif
            @endauth
        </div>

        {{-- PESAN SUKSES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- FORM PENCARIAN DAN FILTER --}}
        <div class="card mb-3">
            <div class="card-body">
                <form id="search-form" method="GET" action="{{ route('courses.index') }}" class="row g-2">

                    <div class="col-md-6">
                        <input type="search" id="live-search" name="q" value="{{ $search }}"
                               class="form-control" placeholder="Cari kode atau nama kursus">
                    </div>

                    <div class="col-md-3">
                        <select id="status-filter" name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="open" @selected($status == 'open')>Open</option>
                            <option value="closed" @selected($status == 'closed')>Closed</option>
                            <option value="draft" @selected($status == 'draft')>Draft</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>

                </form>
            </div>
        </div>

        {{-- HASIL KURSUS --}}
        @include('courses._result')

    </div>
</div>

@endsection

{{-- AJAX LIVE SEARCH, FILTER DAN PAGINATION --}}
@section('scripts')
<script>
(function () {
    function initCourseAjax() {
        var $ = window.jQuery;
        var searchTimer;
        var indexUrl = @json(route('courses.index'));

        // Memuat data kursus lalu mengganti hasil lama
        function loadCourses(url, params) {
            $('#course-results').css('opacity', '0.5');

            $.get(url, params)
                .done(function (html) {
                    var fresh = $('<div>').html(html).find('#course-results');
                    if (fresh.length) {
                        $('#course-results').replaceWith(fresh);
                    }
                })
                .fail(function () {
                    console.error('Gagal memuat hasil kursus.');
                })
                .always(function () {
                    $('#course-results').css('opacity', '1');
                });
        }

        // Mengambil nilai filter saat ini
        function currentFilters() {
            return {
                q: $('#live-search').val(),
                status: $('#status-filter').val()
            };
        }

        // Form pencarian
        $(document).on('submit', '#search-form', function (e) {
            e.preventDefault();
            loadCourses(indexUrl, currentFilters());
        });

        // Live search (tunda 300 ms)
        $(document).on('input', '#live-search', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                loadCourses(indexUrl, currentFilters());
            }, 300);
        });

        // Filter status
        $(document).on('change', '#status-filter', function () {
            loadCourses(indexUrl, currentFilters());
        });

        // Pagination AJAX
        $(document).on('click', '#course-results .pagination a', function (e) {
            e.preventDefault();
            loadCourses($(this).attr('href'), currentFilters());
        });
    }

    // Pastikan jQuery tersedia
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