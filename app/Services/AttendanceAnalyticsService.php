<?php

namespace App\Services;

use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class AttendanceAnalyticsService
{
    /**
     * Build a 7-row (Mon-Sun) x N-week heatmap grid for a student over a given date range.
     *
     * @return array{
     *     weeks: array<int, array<int, array<string, mixed>|null>>,
     *     monthLabels: array<int, string>,
     *     startDate: string,
     *     endDate: string,
     *     stats: array<string, int|float>,
     *     recordsByDate: array<string, array<string, mixed>>
     * }
     */
    public function buildStudentHeatmap(int $studentId, ?int $year = null, string $range = 'year'): array
    {
        $today = Carbon::today();

        if ($range === '6months') {
            $endDate = $today->copy();
            $startDate = $today->copy()->subMonths(6)->startOfWeek(Carbon::MONDAY);
        } elseif ($range === '90days') {
            $endDate = $today->copy();
            $startDate = $today->copy()->subDays(90)->startOfWeek(Carbon::MONDAY);
        } else {
            $targetYear = $year ?? (int) $today->year;
            $startDate = Carbon::create($targetYear, 1, 1)->startOfDay();
            $endDate = Carbon::create($targetYear, 12, 31)->endOfDay();
        }

        $records = StudentAttendance::query()
            ->where('student_id', $studentId)
            ->whereBetween('attendance_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('attendance_date')
            ->get();

        $recordsByDate = [];
        foreach ($records as $record) {
            $dateKey = $record->attendance_date->toDateString();
            $recordsByDate[$dateKey] = [
                'id' => $record->id,
                'date' => $dateKey,
                'formatted_date' => $record->attendance_date->translatedFormat('l, d M Y'),
                'status' => $record->status,
                'status_label' => $record->status_label,
                'check_in_time' => $record->check_in_time ? substr((string) $record->check_in_time, 0, 5) : null,
                'check_out_time' => $record->check_out_time ? substr((string) $record->check_out_time, 0, 5) : null,
                'note' => $record->note,
            ];
        }

        $holidays = SchoolHoliday::mapForYear((int) $startDate->year);
        if ($endDate->year !== $startDate->year) {
            $holidays += SchoolHoliday::mapForYear((int) $endDate->year);
        }

        $gridStart = $startDate->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $endDate->copy()->endOfWeek(Carbon::SUNDAY);

        $weeks = [];
        $monthLabels = [];
        $lastMonthSeen = null;

        $cursor = $gridStart->copy();
        $weekIndex = 0;

        while ($cursor->lte($gridEnd)) {
            $weekColumn = [];
            $monthForColumn = null;

            for ($dayOfWeek = 0; $dayOfWeek < 7; $dayOfWeek++) {
                $inRange = $cursor->between($startDate, $endDate);
                $dateKey = $cursor->toDateString();

                if (! $inRange) {
                    $weekColumn[] = null;
                } else {
                    if ($monthForColumn === null && ($cursor->day <= 7 || $weekIndex === 0)) {
                        $monthKey = $cursor->format('Y-m');
                        if ($monthKey !== $lastMonthSeen) {
                            $monthForColumn = $cursor->translatedFormat('M');
                            $lastMonthSeen = $monthKey;
                        }
                    }

                    $rec = $recordsByDate[$dateKey] ?? null;
                    $holidayName = $holidays[$dateKey] ?? null;

                    $weekColumn[] = [
                        'date' => $dateKey,
                        'day' => $cursor->day,
                        'formatted_date' => $cursor->translatedFormat('l, d M Y'),
                        'status' => $rec['status'] ?? null,
                        'status_label' => $rec['status_label'] ?? ($holidayName ? "Libur: {$holidayName}" : ($cursor->isWeekend() ? 'Akhir Pekan' : 'Belum Diabsen')),
                        'check_in_time' => $rec['check_in_time'] ?? null,
                        'check_out_time' => $rec['check_out_time'] ?? null,
                        'note' => $rec['note'] ?? $holidayName,
                        'is_weekend' => $cursor->isWeekend(),
                        'is_holiday' => $holidayName !== null,
                        'holiday_name' => $holidayName,
                        'is_today' => $cursor->isSameDay($today),
                        'is_future' => $cursor->gt($today),
                    ];
                }

                $cursor->addDay();
            }

            $weeks[$weekIndex] = $weekColumn;
            $monthLabels[$weekIndex] = $monthForColumn ?? '';
            $weekIndex++;
        }

        return [
            'weeks' => $weeks,
            'monthLabels' => $monthLabels,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'stats' => $this->computeStatsFromCollection($records),
            'recordsByDate' => $recordsByDate,
        ];
    }

    /**
     * Compute attendance summary stats and streaks from a collection of StudentAttendance records.
     *
     * @param Collection<int, StudentAttendance> $records
     * @return array<string, int|float>
     */
    public function computeStatsFromCollection(Collection $records): array
    {
        $total = $records->count();
        $hadir = $records->where('status', StudentAttendance::STATUS_HADIR)->count();
        $terlambat = $records->where('status', StudentAttendance::STATUS_TERLAMBAT)->count();
        $izin = $records->where('status', StudentAttendance::STATUS_IZIN)->count();
        $sakit = $records->where('status', StudentAttendance::STATUS_SAKIT)->count();
        $alpha = $records->where('status', StudentAttendance::STATUS_ALPHA)->count();

        $presentCount = $hadir + $terlambat;
        $percentage = $total > 0 ? round(($presentCount / $total) * 100, 1) : 0.0;

        // Calculate current & longest attendance streak (hadir or terlambat)
        $sorted = $records->sortBy('attendance_date')->values();
        $longestStreak = 0;
        $runningStreak = 0;

        foreach ($sorted as $rec) {
            if (in_array($rec->status, [StudentAttendance::STATUS_HADIR, StudentAttendance::STATUS_TERLAMBAT], true)) {
                $runningStreak++;
                if ($runningStreak > $longestStreak) {
                    $longestStreak = $runningStreak;
                }
            } else {
                $runningStreak = 0;
            }
        }

        $currentStreak = $runningStreak;

        return [
            'total' => $total,
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'izin' => $izin,
            'sakit' => $sakit,
            'alpha' => $alpha,
            'present_total' => $presentCount,
            'absent_total' => $izin + $sakit + $alpha,
            'percentage' => $percentage,
            'current_streak' => $currentStreak,
            'longest_streak' => $longestStreak,
        ];
    }

    /**
     * Build a full attendance report (per-student recap + daily matrix) for a class and date period.
     *
     * @return array{
     *     rows: array<int, array<string, mixed>>,
     *     dates: array<int, array{date: string, day: int, day_name: string, is_weekend: bool}>,
     *     summary: array<string, int|float>
     * }
     */
    public function buildPeriodReport(?int $classId, string $startDate, string $endDate, ?string $statusFilter = null, ?int $academicYearId = null): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $historicalStudentIds = $classId
            ? StudentAttendance::query()
                ->where('class_id', $classId)
                ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
                ->when($academicYearId, fn ($q) => $q->where('academic_year_id', $academicYearId))
                ->distinct()
                ->pluck('student_id')
                ->all()
            : [];

        $students = Student::query()
            ->select(['id', 'first_name', 'last_name', 'nis', 'class_id', 'status'])
            ->with('classes:id,name')
            ->when($classId, function ($q) use ($classId, $historicalStudentIds) {
                $q->where(function ($inner) use ($classId, $historicalStudentIds) {
                    $inner->where('class_id', $classId);
                    if (! empty($historicalStudentIds)) {
                        $inner->orWhereIn('id', $historicalStudentIds);
                    }
                });
            })
            ->orderBy('class_id')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $attendances = StudentAttendance::query()
            ->select(['id', 'student_id', 'class_id', 'attendance_date', 'status', 'check_in_time', 'note'])
            ->whereIn('student_id', $students->pluck('id'))
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->when($academicYearId, fn ($q) => $q->where('academic_year_id', $academicYearId))
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->get()
            ->groupBy('student_id');

        $dates = [];
        $period = CarbonPeriod::create($start, $end);
        foreach ($period as $date) {
            $dates[] = [
                'date' => $date->toDateString(),
                'day' => $date->day,
                'day_name' => $date->translatedFormat('D'),
                'is_weekend' => $date->isWeekend(),
            ];
        }

        $rows = [];
        $sumHadir = 0;
        $sumTerlambat = 0;
        $sumIzin = 0;
        $sumSakit = 0;
        $sumAlpha = 0;
        $sumTotal = 0;

        foreach ($students as $student) {
            $studentRecords = $attendances->get($student->id, collect());
            $stats = $this->computeStatsFromCollection($studentRecords);

            $dailyMap = [];
            foreach ($studentRecords as $rec) {
                $dailyMap[$rec->attendance_date->toDateString()] = [
                    'status' => $rec->status,
                    'short' => StudentAttendance::statusShortLabels()[$rec->status] ?? '-',
                    'label' => $rec->status_label,
                    'check_in_time' => $rec->check_in_time ? substr((string) $rec->check_in_time, 0, 5) : null,
                    'note' => $rec->note,
                ];
            }

            $rows[] = [
                'student_id' => $student->id,
                'nis' => $student->nis,
                'full_name' => $student->full_name,
                'class_name' => $student->classes?->name ?? '-',
                'status_siswa' => $student->status,
                'hadir' => $stats['hadir'],
                'terlambat' => $stats['terlambat'],
                'izin' => $stats['izin'],
                'sakit' => $stats['sakit'],
                'alpha' => $stats['alpha'],
                'total' => $stats['total'],
                'percentage' => $stats['percentage'],
                'current_streak' => $stats['current_streak'],
                'daily' => $dailyMap,
            ];

            $sumHadir += $stats['hadir'];
            $sumTerlambat += $stats['terlambat'];
            $sumIzin += $stats['izin'];
            $sumSakit += $stats['sakit'];
            $sumAlpha += $stats['alpha'];
            $sumTotal += $stats['total'];
        }

        $avgPercentage = $sumTotal > 0
            ? round((($sumHadir + $sumTerlambat) / $sumTotal) * 100, 1)
            : 0.0;

        return [
            'rows' => $rows,
            'dates' => $dates,
            'summary' => [
                'total_students' => count($rows),
                'total_records' => $sumTotal,
                'hadir' => $sumHadir,
                'terlambat' => $sumTerlambat,
                'izin' => $sumIzin,
                'sakit' => $sumSakit,
                'alpha' => $sumAlpha,
                'average_percentage' => $avgPercentage,
            ],
        ];
    }
}
