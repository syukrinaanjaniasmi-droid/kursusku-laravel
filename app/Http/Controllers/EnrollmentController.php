<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    // Menampilkan seluruh data pendaftaran
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    // Menampilkan formulir pendaftaran
    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    // Menyimpan data pendaftaran
    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'participant_id' => [
                    'required',
                    'exists:participants,id'
                ],
                'course_id' => [
                    'required',
                    'exists:courses,id',
                    Rule::unique('enrollments')->where(
                        fn ($query) => $query->where(
                            'participant_id',
                            $request->participant_id
                        )
                    ),
                ],
            ],
            [
                'course_id.unique' =>
                    'Participant ini sudah terdaftar pada kursus tersebut.',
            ]
        );

        // Memastikan kursus tersedia
        $course = Course::findOrFail($data['course_id']);

        if ($course->status !== 'open') {
            throw ValidationException::withMessages([
                'course_id' => 'Kursus ini sudah ditutup dan tidak menerima pendaftaran.',
            ]);
        }

        // Memastikan kuota belum penuh
        $taken = $course->enrollments()->count();

        if ($taken >= $course->quota) {
            throw ValidationException::withMessages([
                'course_id' => 'Maaf, kuota kursus ini sudah penuh.',
            ]);
        }

        // Menyimpan pendaftaran
        $data['status'] = 'registered';

        Enrollment::create($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    // Mengecek ketersediaan kuota kursus
    public function availability(Course $course)
    {
        $taken = $course->enrollments()->count();

        return response()->json([
            'course' => $course->name,
            'quota' => $course->quota,
            'remaining' => max($course->quota - $taken, 0),
        ]);
    }

    public function destroy(Enrollment $enrollment)
{
    $enrollment->delete();

    return redirect()->route('enrollments.index')
        ->with('success', 'Pendaftaran berhasil dihapus.');
}

}
