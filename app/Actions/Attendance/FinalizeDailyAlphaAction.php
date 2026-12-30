<?php

namespace App\Actions\Attendance;

use App\Jobs\SendAttendanceAlertJob;
use App\Models\AcademicYear;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;

class FinalizeDailyAlphaAction
{
    /**
     * Mark all active students (in a class or school-wide) who have NOT scanned / been recorded on $date as ALPHA.
     * Automatically skips Sundays and registered School Holidays unless forced.
     *
     * @return array{marked: int, skipped_holiday: bool, holiday_name: ?string}
     */
    public function execute(
        string $date,
        ?int $classId = null,
        ?int $recordedBy = null,
        bool $forceOnHoliday = false,
    ): array {
        $carbonDate = Carbon::parse($date);

        if (! $forceOnHoliday) {
            if ($carbonDate->isSunday()) {
                return [
                    'marked' => 0,
                    'skipped_holiday' => true,
                    'holiday_name' => 'Hari Minggu (Libur Pekanan)',
                ];
            }

            $holiday = SchoolHoliday::findByDate($date);
            if ($holiday) {
                return [
                    'marked' => 0,
                    'skipped_holiday' => true,
                    'holiday_name' => $holiday->name,
                ];
            }
        }

        $recordedStudentIds = StudentAttendance::query()
            ->whereDate('attendance_date', $date)
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->pluck('student_id')
            ->all();

        $missingStudents = Student::query()
            ->where('status', 'active')
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->when(! empty($recordedStudentIds), fn ($q) => $q->whereNotIn('id', $recordedStudentIds))
            ->get();

        if ($missingStudents->isEmpty()) {
            return [
                'marked' => 0,
                'skipped_holiday' => false,
                'holiday_name' => null,
            ];
        }

        $activeYearId = AcademicYear::active()?->id;
        $marked = 0;

        foreach ($missingStudents as $student) {
            $attendance = StudentAttendance::create([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'academic_year_id' => $activeYearId,
                'attendance_date' => $date,
                'status' => StudentAttendance::STATUS_ALPHA,
                'note' => 'Finalisasi otomatis: Tidak hadir tanpa keterangan',
                'recorded_by' => $recordedBy,
            ]);

            SendAttendanceAlertJob::dispatch($attendance->id);
            $marked++;
        }

        return [
            'marked' => $marked,
            'skipped_holiday' => false,
            'holiday_name' => null,
        ];
    }
}
