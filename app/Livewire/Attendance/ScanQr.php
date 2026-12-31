<?php

namespace App\Livewire\Attendance;

use App\Actions\Attendance\FinalizeDailyAlphaAction;
use App\Actions\Attendance\RecordQrAttendanceAction;
use App\Models\Classes;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.attendance')]
#[Title('Scan QR Absensi Siswa')]
class ScanQr extends Component
{
    public string $scanMode = 'check_in';
    public string $attendanceDate;
    public string $lateThreshold = '07:15';
    public string $manualCode = '';
    public ?array $lastResult = null;

    public ?string $flashMessage = null;
    public bool $onlyIncompleteClasses = true;
    public ?int $inspectClassId = null;

    public function toggleInspectClass(int $classId): void
    {
        $this->inspectClassId = $this->inspectClassId === $classId ? null : $classId;
    }

    public function mount(): void
    {
        $this->authorize('scan', StudentAttendance::class);
        $this->attendanceDate = now()->toDateString();
        $this->lateThreshold = RecordQrAttendanceAction::resolveLateThreshold();
    }

    public function finalizeTodayAlpha(): void
    {
        Gate::authorize('finalize-daily-alpha');

        $result = app(FinalizeDailyAlphaAction::class)->execute(
            date: $this->attendanceDate,
            classId: null,
            recordedBy: Auth::id(),
        );

        if ($result['skipped_holiday']) {
            $this->flashMessage = "Dilewati: Tanggal ini adalah hari libur ({$result['holiday_name']}).";

            return;
        }

        $this->flashMessage = $result['marked'] > 0
            ? "Finalisasi Auto-Alpa selesai: {$result['marked']} siswa yang belum scan hari ini ditandai Alpa."
            : 'Seluruh siswa aktif sudah memiliki catatan kehadiran untuk tanggal ini.';
    }

    public function getCurrentHolidayProperty(): ?string
    {
        $carbon = \Carbon\Carbon::parse($this->attendanceDate);
        if ($carbon->isSunday()) {
            return 'Hari Minggu (Libur Pekanan)';
        }

        return SchoolHoliday::findByDate($this->attendanceDate)?->name;
    }

    public function submitManual(): void
    {
        $code = trim($this->manualCode);
        $this->manualCode = '';

        if ($code === '') {
            return;
        }

        $this->processScan($code);
    }

    public function processScan(string $rawCode): void
    {
        $this->authorize('scan', StudentAttendance::class);

        $result = app(RecordQrAttendanceAction::class)->execute(
            rawCode: $rawCode,
            scanMode: $this->scanMode,
            attendanceDate: $this->attendanceDate,
            lateThreshold: $this->lateThreshold,
            recordedBy: Auth::id(),
        );

        $this->lastResult = $result;
        $this->dispatch('qr-scan-feedback', tone: $result['tone']);
    }

    public function getTodayStatsProperty(): array
    {
        $statusCounts = StudentAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pulang = StudentAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->whereNotNull('check_out_time')
            ->count();

        return [
            'total' => (int) $statusCounts->sum(),
            'hadir' => (int) ($statusCounts[StudentAttendance::STATUS_HADIR] ?? 0),
            'terlambat' => (int) ($statusCounts[StudentAttendance::STATUS_TERLAMBAT] ?? 0),
            'pulang' => $pulang,
        ];
    }

    public function getRecentScansProperty()
    {
        return StudentAttendance::query()
            ->with(['student', 'schoolClass'])
            ->whereDate('attendance_date', $this->attendanceDate)
            ->orderByDesc('updated_at')
            ->limit(15)
            ->get();
    }

    public function getClassScanSummaryProperty(): array
    {
        $classes = Classes::query()->orderBy('name')->get();

        $activeByClass = Student::query()
            ->where('status', 'active')
            ->selectRaw('class_id, COUNT(*) as total')
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $scannedByClass = StudentAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->selectRaw('class_id, COUNT(DISTINCT student_id) as total')
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $rows = [];
        $totalUnscannedStudents = 0;
        $incompleteClassCount = 0;

        foreach ($classes as $class) {
            $total = (int) ($activeByClass[$class->id] ?? 0);
            if ($total === 0) {
                continue;
            }

            $scanned = min($total, (int) ($scannedByClass[$class->id] ?? 0));
            $unscanned = max(0, $total - $scanned);
            $percentage = (int) round(($scanned / $total) * 100);

            if ($unscanned > 0) {
                $incompleteClassCount++;
                $totalUnscannedStudents += $unscanned;
            }

            $state = match (true) {
                $scanned === 0 => 'belum_sama_sekali',
                $unscanned > 0 => 'sebagian',
                default => 'lengkap',
            };

            $rows[] = [
                'class_id' => $class->id,
                'class_name' => $class->name,
                'total' => $total,
                'scanned' => $scanned,
                'unscanned' => $unscanned,
                'percentage' => $percentage,
                'state' => $state,
            ];
        }

        usort($rows, function (array $a, array $b): int {
            if ($a['unscanned'] !== $b['unscanned']) {
                return $b['unscanned'] <=> $a['unscanned'];
            }

            return strcmp($a['class_name'], $b['class_name']);
        });

        $visibleRows = $this->onlyIncompleteClasses
            ? array_values(array_filter($rows, fn (array $r) => $r['unscanned'] > 0))
            : $rows;

        return [
            'rows' => $visibleRows,
            'total_classes' => count($rows),
            'incomplete_classes' => $incompleteClassCount,
            'total_unscanned_students' => $totalUnscannedStudents,
        ];
    }

    public function getInspectClassUnscannedStudentsProperty()
    {
        if (! $this->inspectClassId) {
            return collect();
        }

        $recordedIds = StudentAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->where('class_id', $this->inspectClassId)
            ->pluck('student_id')
            ->all();

        return Student::query()
            ->where('class_id', $this->inspectClassId)
            ->where('status', 'active')
            ->when(! empty($recordedIds), fn ($q) => $q->whereNotIn('id', $recordedIds))
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    public function render()
    {
        return view('livewire.attendance.scan-qr');
    }
}
