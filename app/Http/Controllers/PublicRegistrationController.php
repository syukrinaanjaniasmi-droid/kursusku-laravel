<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PublicRegistrationController extends Controller
{
    // Menampilkan halaman registrasi
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('registrations.create', compact('courses'));
    }

    // Menyimpan pendaftaran visitor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'course_id.exists' => 'Kursus tidak ditemukan.',
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photoPath = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                &$photoPath
            ) {
                // Periksa kursus
                $course = Course::whereKey($validated['course_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($course->status !== 'open') {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kursus sudah ditutup.',
                    ]);
                }

                // Periksa kuota
                $taken = $course->enrollments()->count();

                if ($taken >= $course->quota) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kuota kursus sudah penuh.',
                    ]);
                }

                // Cari peserta berdasarkan email
                $participant = Participant::firstOrCreate(
                    ['email' => $validated['email']],
                    [
                        'name' => $validated['name'],
                        'phone' => $validated['phone'] ?? null,
                    ]
                );

                // Upload foto
                if ($request->hasFile('photo')) {
                    $photoPath = $request->file('photo')
                        ->store('participants', 'public');

                    $participant->photo = $photoPath;
                    $participant->save();
                }

                // Periksa pendaftaran ganda
                $alreadyRegistered = Enrollment::where(
                    'participant_id',
                    $participant->id
                )->where(
                    'course_id',
                    $course->id
                )->exists();

                if ($alreadyRegistered) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Anda sudah terdaftar pada kursus ini.',
                    ]);
                }

                // Simpan pendaftaran
                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);
            });

        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            if (
                $e instanceof \Illuminate\Database\QueryException
                && $e->getCode() === '23000'
            ) {
                throw ValidationException::withMessages([
                    'course_id' => 'Anda sudah terdaftar pada kursus ini.',
                ]);
            }

            throw $e;
        }

        return redirect()->route('home')
            ->with('success', 'Pendaftaran berhasil! Terima kasih telah mendaftar.');
    }
}
