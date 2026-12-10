<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter tanggal
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        // Query dasar
        $query = AuditLog::query();

        // Filter nama user
        if ($request->filled('actor')) {
            $query->where('actor', 'like', '%' . $request->actor . '%');
        }

        // Filter role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter aksi
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter modul
        if ($request->filled('model')) {
            $query->where('model_type', $request->model);
        }

        // Filter tanggal awal
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        // Filter tanggal akhir
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // Statistik aktivitas berdasarkan filter
        $stats = [
            'total' => (clone $query)->count(),

            'create' => (clone $query)
                ->whereRaw('UPPER(action) = ?', ['CREATE'])
                ->count(),

            'update' => (clone $query)
                ->whereRaw('UPPER(action) = ?', ['UPDATE'])
                ->count(),

            'delete' => (clone $query)
                ->whereRaw('UPPER(action) = ?', ['DELETE'])
                ->count(),
        ];

        // Data tabel audit log
        $logs = (clone $query)
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        // Pilihan filter
        $roles = AuditLog::whereNotNull('role')
            ->distinct()
            ->orderBy('role')
            ->pluck('role');

        $actions = AuditLog::whereNotNull('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $models = AuditLog::whereNotNull('model_type')
            ->distinct()
            ->orderBy('model_type')
            ->pluck('model_type');

        // Tampilkan halaman Audit Log
        return view('admin.audit-logs', compact(
            'stats',
            'logs',
            'roles',
            'actions',
            'models'
        ));
    }
}
