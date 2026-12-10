@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">Dashboard Analitik</h1>
            <p class="text-muted mb-0">Data diambil langsung dari database.</p>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="d-flex gap-2 flex-wrap align-items-end">
            <div>
                <label class="form-label small mb-0" for="from">Dari</label>
                <input type="date" id="from" name="from" value="{{ $from->toDateString() }}" class="form-control form-control-sm">
            </div>
            <div>
                <label class="form-label small mb-0" for="to">Sampai</label>
                <input type="date" id="to" name="to" value="{{ $to->toDateString() }}" class="form-control form-control-sm">
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </form>
    </div>

    {{-- SHORTCUT KHUSUS ADMIN --}}
    @if (auth()->user()->role === 'admin')
        <div class="mb-3">
            <a href="{{ route('admin.audit-logs') }}" class="btn btn-dark btn-sm">
                <i class="bi bi-journal-text"></i> Lihat Audit Log Aktivitas
            </a>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    {{-- KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-left:6px solid #2563eb !important">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Total Kursus</div>
                    <div class="fs-2 fw-bold">{{ $kpi['courses'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-left:6px solid #16a34a !important">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Kursus Open</div>
                    <div class="fs-2 fw-bold">{{ $kpi['open_courses'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-left:6px solid #7c3aed !important">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Total Peserta</div>
                    <div class="fs-2 fw-bold">{{ $kpi['participants'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-left:6px solid #ea580c !important">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Pendaftaran (periode)</div>
                    <div class="fs-2 fw-bold">{{ $kpi['enrollments'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-left:6px solid #dc2626 !important">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Keterisian Kuota</div>
                    <div class="fs-2 fw-bold">{{ $kpi['fill_rate'] }}%</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-left:6px solid #0891b2 !important">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Estimasi Pendapatan (periode)</div>
                    <div class="fs-2 fw-bold">Rp {{ number_format($kpi['revenue'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK (khusus admin) --}}
    @if (auth()->user()->role === 'admin')
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Grafik 1: Enrollment per Course</h2>
                    <canvas id="chartCourse"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Grafik 2: Trend Enrollment per Bulan</h2>
                    <canvas id="chartTrend"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Grafik 3: Komposisi Status Kursus</h2>
                    <div style="max-width:320px;margin:auto"><canvas id="chartStatus"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Grafik 4: Keterisian Kuota per Kursus (%)</h2>
                    <canvas id="chartFill"></canvas>
                </div>
            </div>
        </div>
    </div>

    @endif

    {{-- TABEL --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="h6 fw-bold">Rincian Kursus</h2>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Icon</th><th>Kode</th><th>Kursus</th><th>Status</th>
                            <th>Pendaftar (periode)</th><th>Terisi / Kuota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $c)
                            <tr>
                                <td>
                                    @if ($c->icon_url)
                                        <img src="{{ $c->icon_url }}"
                                             alt="Icon {{ $c->name }}"
                                             width="36" height="36"
                                             style="object-fit:cover;border-radius:8px">
                                    @else
                                        <span class="d-inline-flex align-items-center justify-content-center fw-bold text-white"
                                              style="width:36px;height:36px;border-radius:8px;background:#2563eb">
                                            {{ strtoupper(substr($c->name, 0, 1)) }}
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $c->code }}</td>
                                <td><a href="{{ route('courses.show', $c) }}" class="text-decoration-none">{{ $c->name }}</a></td>
                                <td>{{ ucfirst($c->status) }}</td>
                                <td>{{ $c->range_count }}</td>
                                <td>{{ $c->total_count }} / {{ $c->quota }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
@if (auth()->user()->role === 'admin')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const intAxis = { y: { beginAtZero: true, ticks: { precision: 0 } } };

    // Grafik 1: Enrollment per Course
    new Chart(document.getElementById('chartCourse'), {
        type: 'bar',
        data: {
            labels: @json($perCourse['labels']),
            datasets: [{ label: 'Jumlah Enrollment', data: @json($perCourse['data']), backgroundColor: '#2563eb' }]
        },
        options: { scales: intAxis }
    });

    // Grafik 2: Trend Enrollment
    new Chart(document.getElementById('chartTrend'), {
        type: 'line',
        data: {
            labels: @json($trend['labels']),
            datasets: [{ label: 'Enrollment', data: @json($trend['data']),
                         borderColor: '#ea580c', backgroundColor: 'rgba(234,88,12,.15)',
                         tension: 0.3, fill: true }]
        },
        options: { scales: intAxis }
    });

    // Grafik 3: Komposisi status kursus
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: @json($courseStatus->keys()),
            datasets: [{ data: @json($courseStatus->values()),
                         backgroundColor: ['#16a34a', '#dc2626', '#9ca3af', '#facc15'] }]
        }
    });

    // Grafik 4: Keterisian kuota (%)
    new Chart(document.getElementById('chartFill'), {
        type: 'bar',
        data: {
            labels: @json($fill['labels']),
            datasets: [{ label: 'Keterisian (%)', data: @json($fill['data']), backgroundColor: '#7c3aed' }]
        },
        options: { indexAxis: 'y', scales: { x: { beginAtZero: true, max: 100 } } }
    });
</script>
@endif
@endsection