<?php

namespace Database\Seeders;

use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudentAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        if (Classes::count() === 0) {
            foreach (['VII A', 'VII B', 'VIII A', 'IX A'] as $className) {
                Classes::firstOrCreate(
                    ['name' => $className],
                    ['description' => "Kelas {$className} SMP Islam Nurul Ulum Kemiri"]
                );
            }
        }

        $classes = Classes::all();

        if (Student::count() === 0 && $classes->isNotEmpty()) {
            $sampleNames = [
                ['Ahmad', 'Fauzi', 'male'],
                ['Siti', 'Aisyah', 'female'],
                ['Muhammad', 'Rizki', 'male'],
                ['Nurul', 'Hidayah', 'female'],
                ['Bagas', 'Pratama', 'male'],
                ['Dewi', 'Lestari', 'female'],
                ['Fajar', 'Nugroho', 'male'],
                ['Aulia', 'Rahmawati', 'female'],
                ['Dimas', 'Saputra', 'male'],
                ['Intan', 'Permatasari', 'female'],
            ];

            foreach ($sampleNames as $index => [$first, $last, $gender]) {
                $class = $classes[$index % $classes->count()];
                Student::firstOrCreate(
                    ['nis' => '2026' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT)],
                    [
                        'first_name' => $first,
                        'last_name' => $last,
                        'email' => strtolower($first . '.' . $last) . '@smpinukemiri.sch.id',
                        'phone' => '08123456' . str_pad((string) ($index + 1000), 4, '0', STR_PAD_LEFT),
                        'address' => 'Desa Kemiri, Kec. Malo, Kab. Bojonegoro',
                        'date_of_birth' => Carbon::create(2012, ($index % 12) + 1, ($index % 25) + 1),
                        'gender' => $gender,
                        'class_id' => $class->id,
                        'status' => 'active',
                    ]
                );
            }
        }

        $students = Student::where('status', 'active')->get();
        if ($students->isEmpty()) {
            return;
        }

        $endDate = Carbon::today();
        $startDate = $endDate->copy()->subDays(120);

        $weightedStatuses = [
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_TERLAMBAT,
            StudentAttendance::STATUS_TERLAMBAT,
            StudentAttendance::STATUS_IZIN,
            StudentAttendance::STATUS_SAKIT,
            StudentAttendance::STATUS_ALPHA,
        ];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            if ($date->isWeekend()) {
                continue;
            }

            foreach ($students as $student) {
                $status = $weightedStatuses[array_rand($weightedStatuses)];
                $checkIn = match ($status) {
                    StudentAttendance::STATUS_HADIR => sprintf('06:%02d:00', rand(40, 59)),
                    StudentAttendance::STATUS_TERLAMBAT => sprintf('07:%02d:00', rand(10, 40)),
                    default => null,
                };
                $note = match ($status) {
                    StudentAttendance::STATUS_TERLAMBAT => 'Terlambat datang ke sekolah',
                    StudentAttendance::STATUS_IZIN => 'Izin keperluan keluarga',
                    StudentAttendance::STATUS_SAKIT => 'Sakit dengan surat keterangan',
                    StudentAttendance::STATUS_ALPHA => 'Tidak hadir tanpa keterangan',
                    default => null,
                };

                StudentAttendance::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'attendance_date' => $date->toDateString(),
                    ],
                    [
                        'class_id' => $student->class_id,
                        'status' => $status,
                        'check_in_time' => $checkIn,
                        'note' => $note,
                    ]
                );
            }
        }
    }
}
