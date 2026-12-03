<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;

class LaporanController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->latest()->get();

        return view('laporan.index', compact('enrollments'));
    }
}