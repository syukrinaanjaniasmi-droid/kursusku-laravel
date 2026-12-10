<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to'   => 'nullable|date|after_or_equal:from',
        ]);

        // Rentang tanggal (default: 6 bulan terakhir)
        $to   = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : now()->endOfDay();

        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : now()->subMonths(5)->startOfMonth();

        // ---------- KPI ----------
        $totalQuota      = (int) Course::sum('quota');
        $totalEnrollment = Enrollment::count();

        $kpi = [
            'courses'      => Course::count(),
            'open_courses' => Course::where('status', 'open')->count(),
            'participants' => Participant::count(),
            'enrollments'  => Enrollment::whereBetween('created_at', [$from, $to])->count(),
            'fill_rate'    => $totalQuota > 0
                ? round($totalEnrollment / $totalQuota * 100, 1)
                : 0,
            'revenue'      => (int) Enrollment::join('courses', 'courses.id', '=', 'enrollments.course_id')
                ->whereBetween('enrollments.created_at', [$from, $to])
                ->sum('courses.fee'),
        ];

        // ---------- Data per kursus ----------
        $courses = Course::query()
            ->withCount([
                'enrollments as range_count' => fn ($q) => $q->whereBetween('created_at', [$from, $to]),
                'enrollments as total_count',
            ])
            ->orderByDesc('range_count')
            ->get();

        // Grafik 1: Enrollment per Course
        $perCourse = [
            'labels' => $courses->pluck('code')->values(),
            'data'   => $courses->pluck('range_count')->values(),
        ];

        // Grafik 2: Trend Enrollment per bulan
        $trend  = ['labels' => [], 'data' => []];
        $cursor = $from->copy()->startOfMonth();
        $guard  = 0;

        while ($cursor->lte($to) && $guard++ < 24) {
            $start = $cursor->copy()->max($from);
            $end   = $cursor->copy()->endOfMonth()->min($to);

            $trend['labels'][] = $cursor->translatedFormat('M Y');
            $trend['data'][]   = Enrollment::whereBetween('created_at', [$start, $end])->count();

            $cursor->addMonth();
        }

        // Grafik 3: Komposisi status kursus
        $courseStatus = Course::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Grafik 4: Persentase keterisian kuota per kursus
        $fill = [
            'labels' => $courses->pluck('code')->values(),
            'data'   => $courses->map(fn ($c) => $c->quota > 0
                ? round($c->total_count / $c->quota * 100, 1)
                : 0)->values(),
        ];

        return view('admin.analytics', compact(
            'kpi', 'courses', 'perCourse', 'trend', 'courseStatus', 'fill', 'from', 'to'
        ));
    }
}