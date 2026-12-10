<?php

namespace App\Http\Controllers;

use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu';

        // Kursus unggulan diambil dari database (4 kursus open terbaru)
        $featured = Course::query()
            ->where('status', 'open')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('siteName', 'featured'));
    }
}
