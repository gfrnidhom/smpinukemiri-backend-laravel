<?php

namespace App\Livewire\Attendance;

use App\Actions\Attendance\FinalizeDailyAlphaAction;
use App\Jobs\SendAttendanceAlertJob;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Outerweb\Settings\Models\Setting;

#[Layout('layouts.attendance')]
#[Title('Input Absensi Harian')]
class DailyInput extends Component
{
    use WithPagination;
    public string $attendanceDate;
    public ?int $selectedClassId = null;
    public array $rows = [];
    public ?string $flashMessage = null;

    public function mount(): void
    {
        $this->attendanceDate = now()->toDateString();
        $this->selectedClassId = Classes::query()->orderBy('name')->value('id');
        $this->loadStudents();
    }

    public function updatedAttendanceDate(): void
    {
        $this->flashMessage = null;
        $this->resetPage();
        $this->loadStudents();
    }

    public function updatedSelectedClassId(): void
    {
        $this->flashMessage = null;
        $this->resetPage();
        $this->loadStudents();
    }

    public function getPaginatedRowsProperty(): LengthAwarePaginator
    {
        $perPage = 15;
        $page = $this->getPage();
        $sliced = array_slice($this->rows, ($page - 1) * $perPage, $perPage, true);

        return new LengthAwarePaginator(
            $sliced,
            count($this->rows),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function loadStudents(): void
    {
        if (! $this->selectedClassId) {
            $this->rows = [];

            return;
        }

        $students = Student::query()
            ->where('class_id', $this->selectedClassId)
            ->where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $existing = StudentAttendance::query()
            ->whereIn('student_id', $students->pluck('id'))
            ->whereDate('attendance_date', $this->attendanceDate)
            ->get()
            ->keyBy('student_id');

        $rows = [];
        foreach ($students as $student) {
            $rec = $existing->get($student->id);
            $rows[$student->id] = [
                'student_id' => $student->id,
                'nis' => $student->nis,
                'full_name' => $student->full_name,
                'status' => $rec?->status ?? StudentAttendance::STATUS_HADIR,
                'check_in_time' => $rec?->check_in_time ? substr((string) $rec->check_in_time, 0, 5) : '07:00',
                'note' => $rec?->note ?? '',
                'already_recorded' => $rec !== null,
            ];
        }

        $this->rows = $rows;
    }

    public function markAll(string $status): void
    {
        if (! array_key_exists($status, StudentAttendance::statusOptions())) {
            return;
        }

        foreach ($this->rows as $studentId => $row) {
            $this->rows[$studentId]['status'] = $status;
            if (in_array($status, [StudentAttendance::STATUS_HADIR, StudentAttendance::STATUS_TERLAMBAT], true)) {
                $this->rows[$studentId]['check_in_time'] = $row['check_in_time'] ?: '07:00';
            } else {
                $this->rows[$studentId]['check_in_time'] = null;
            }
        }
    }

    public function setRowStatus(int $studentId, string $status): void
    {
        if (! isset($this->rows[$studentId]) || ! array_key_exists($status, StudentAttendance::statusOptions())) {
            return;
        }

        $this->rows[$studentId]['status'] = $status;
        if (in_array($status, [StudentAttendance::STATUS_HADIR, StudentAttendance::STATUS_TERLAMBAT], true)) {
            $this->rows[$studentId]['check_in_time'] = $this->rows[$studentId]['check_in_time'] ?: '07:00';
        } else {
            $this->rows[$studentId]['check_in_time'] = null;
        }
    }

    public function saveAttendance(): void
    {
        if (! $this->selectedClassId || empty($this->rows)) {
            return;
        }

        $recorderId = Auth::id();
        $activeYearId = AcademicYear::active()?->id;
        $saved = 0;

        foreach ($this->rows as $row) {
            $attendance = StudentAttendance::updateOrCreate(
                [
                    'student_id' => $row['student_id'],
                    'attendance_date' => $this->attendanceDate,
                ],
                [
                    'class_id' => $this->selectedClassId,
                    'academic_year_id' => $activeYearId,
                    'status' => $row['status'],
                    'check_in_time' => $row['check_in_time'] ?: null,
                    'note' => trim((string) ($row['note'] ?? '')) ?: null,
                    'recorded_by' => $recorderId,
                ]
            );

            if (in_array($row['status'], [StudentAttendance::STATUS_ALPHA, StudentAttendance::STATUS_TERLAMBAT], true)) {
                SendAttendanceAlertJob::dispatch($attendance->id);
            }

            $saved++;
        }

        $this->loadStudents();
        $this->flashMessage = "Berhasil menyimpan {$saved} data absensi untuk tanggal " . \Carbon\Carbon::parse($this->attendanceDate)->translatedFormat('d M Y') . '.';
    }

    public function finalizeUnrecordedAlpha(): void
    {
        Gate::authorize('finalize-daily-alpha');

        if (! $this->selectedClassId) {
            return;
        }

        $result = app(FinalizeDailyAlphaAction::class)->execute(
            date: $this->attendanceDate,
            classId: $this->selectedClassId,
            recordedBy: Auth::id(),
        );

        if ($result['skipped_holiday']) {
            $this->flashMessage = "Dilewati: Tanggal ini adalah hari libur ({$result['holiday_name']}).";

            return;
        }

        $this->loadStudents();
        $this->flashMessage = $result['marked'] > 0
            ? "Auto-Alpa selesai: {$result['marked']} siswa yang belum tercatat otomatis ditandai Alpa."
            : 'Semua siswa di kelas ini sudah memiliki catatan absensi hari ini.';
    }

    public function getCurrentHolidayProperty(): ?string
    {
        $carbon = \Carbon\Carbon::parse($this->attendanceDate);
        if ($carbon->isSunday()) {
            return 'Hari Minggu (Libur Pekanan)';
        }

        return SchoolHoliday::findByDate($this->attendanceDate)?->name;
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function getSummaryCountsProperty(): array
    {
        $col = collect($this->rows);

        return [
            'total' => $col->count(),
            'hadir' => $col->where('status', StudentAttendance::STATUS_HADIR)->count(),
            'terlambat' => $col->where('status', StudentAttendance::STATUS_TERLAMBAT)->count(),
            'izin' => $col->where('status', StudentAttendance::STATUS_IZIN)->count(),
            'sakit' => $col->where('status', StudentAttendance::STATUS_SAKIT)->count(),
            'alpha' => $col->where('status', StudentAttendance::STATUS_ALPHA)->count(),
        ];
    }

    public function render()
    {
        return view('livewire.attendance.daily-input');
    }
}
