<?php

namespace App\Livewire\Attendance;

use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.attendance')]
#[Title('Input Absensi Harian')]
class DailyInput extends Component
{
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
        $this->loadStudents();
    }

    public function updatedSelectedClassId(): void
    {
        $this->flashMessage = null;
        $this->loadStudents();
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
        $saved = 0;

        foreach ($this->rows as $row) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $row['student_id'],
                    'attendance_date' => $this->attendanceDate,
                ],
                [
                    'class_id' => $this->selectedClassId,
                    'status' => $row['status'],
                    'check_in_time' => $row['check_in_time'] ?: null,
                    'note' => trim((string) ($row['note'] ?? '')) ?: null,
                    'recorded_by' => $recorderId,
                ]
            );
            $saved++;
        }

        $this->loadStudents();
        $this->flashMessage = "Berhasil menyimpan {$saved} data absensi untuk tanggal " . \Carbon\Carbon::parse($this->attendanceDate)->translatedFormat('d M Y') . '.';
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
