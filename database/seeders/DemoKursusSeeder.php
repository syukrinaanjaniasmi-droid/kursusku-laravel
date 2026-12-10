<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoKursusSeeder extends Seeder
{
    public function run(): void
    {
        // Akun operator
        $op = User::firstOrNew(['email' => 'operator@kursusku.test']);
        $op->forceFill([
            'name'     => 'Operator Satu',
            'username' => 'operator',
            'password' => Hash::make('password123'),
            'role'     => 'operator',
        ])->save();

        // 10 kursus
        $list = [
            ['WEB-01', 'Web Dasar Banget',        'open'],
            ['PHP-01', 'PHP Dasar',               'open'],
            ['LAR-01', 'Laravel Fundamental',     'open'],
            ['UI-01',  'UI Web Dasar',            'open'],
            ['JS-01',  'JavaScript Pemula',       'open'],
            ['DB-01',  'Basis Data MySQL',        'open'],
            ['GIT-01', 'Git dan GitHub',          'open'],
            ['API-01', 'REST API dengan Laravel', 'closed'],
            ['SEC-01', 'Keamanan Aplikasi Web',   'draft'],
            ['PY-01',  'Python Dasar',            'open'],
        ];

        $courses = [];
        foreach ($list as [$code, $name, $status]) {
            $courses[] = Course::firstOrCreate(['code' => $code], [
                'name'        => $name,
                'status'      => $status,
                'quota'       => 30,
                'fee'         => 350000,
                'start_date'  => now()->addDays(14)->toDateString(),
                'description' => "Kursus {$name}: materi dasar sampai praktik langsung.",
            ]);
        }

        // 12 peserta
        $names = ['Ani', 'Budi', 'Citra', 'Dedi', 'Eka', 'Fajar', 'Gita', 'Hadi', 'Indah', 'Joko', 'Kiki', 'Lina'];
        $participants = [];
        foreach ($names as $n) {
            $participants[] = Participant::firstOrCreate(
                ['email' => strtolower($n) . '@example.com'],
                ['name' => $n, 'phone' => '0812' . rand(10000000, 99999999)]
            );
        }

        // Pendaftaran tersebar 5 bulan terakhir
        foreach ($courses as $course) {
            foreach (collect($participants)->random(rand(3, 9)) as $p) {
                $e = Enrollment::firstOrNew(
                    ['participant_id' => $p->id, 'course_id' => $course->id],
                    ['status' => 'registered']
                );

                if (!$e->exists) {
                    $e->created_at = now()->subDays(rand(0, 150));
                    $e->save();
                }
            }
        }
    }
}