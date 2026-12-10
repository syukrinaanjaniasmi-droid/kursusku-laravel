<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $status = trim((string) $request->query('status', ''));

        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()

            ->withCount('enrollments')

            // PENCARIAN KODE DAN NAMA KURSUS
            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");

                });

            })

            ->when(
                in_array($status, $allowedStatuses, true),

                function ($query) use ($status) {

                    $query->where('status', $status);

                }
            )

            ->orderBy('name')

            ->paginate(10)

            ->withQueryString();

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $this->withUploads($request, $request->validated());

        Course::create($data);

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        $course->loadCount('enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $this->withUploads($request, $request->validated(), $course);

        $course->update($data);

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        // Hapus file cover, icon, dan video dari storage
        foreach (['cover', 'icon', 'video'] as $field) {
            if ($course->$field) {
                Storage::disk('public')->delete($course->$field);
            }
        }

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    private function withUploads(Request $request, array $data, ?Course $course = null): array
    {
        foreach (['cover', 'icon', 'video'] as $field) {

            if ($request->hasFile($field)) {

                if ($course && $course->$field) {
                    Storage::disk('public')->delete($course->$field);
                }

                $data[$field] = $request->file($field)
                    ->store("courses/{$field}", 'public');
            }
        }

        return $data;
    }
}