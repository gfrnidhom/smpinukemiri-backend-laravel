<?php

namespace App\Livewire\Attendance;

use App\Models\Student;
use App\Models\StudentAttendance;
use App\Services\AttendanceAnalyticsService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.attendance')]
#[Title('Detail Siswa')]
class StudentDetail extends Component
{
    use WithPagination;
    public Student $student;
    public int $selectedYear;
    public string $selectedRange = 'year';
    public ?int $filterMonth = null;
    public ?string $filterStatus = null;

    public function mount(Student $student): void
    {
        $this->student = $student->load(['classes', 'classHistories.schoolClass', 'classHistories.academicYear']);
        $this->student->ensureQrToken();
        $this->selectedYear = (int) now()->year;
    }

    public function regenerateQr(): void
    {
        Gate::authorize('manage-id-cards');

        $this->student->qr_token = Student::generateQrToken($this->student->nis);
        $this->student->save();
    }

    public function getHeatmapProperty(): array
    {
        return app(AttendanceAnalyticsService::class)->buildStudentHeatmap(
            $this->student->id,
            $this->selectedYear,
            $this->selectedRange
        );
    }

    public function updated($property): void
    {
        if (in_array($property, ['selectedYear', 'selectedRange', 'filterMonth', 'filterStatus'], true)) {
            $this->resetPage();
        }
    }

    public function getHistoryProperty()
    {
        return StudentAttendance::query()
            ->with('recorder')
            ->where('student_id', $this->student->id)
            ->when($this->selectedRange === 'year', fn ($q) => $q->whereYear('attendance_date', $this->selectedYear))
            ->when($this->filterMonth, fn ($q) => $q->whereMonth('attendance_date', $this->filterMonth))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->orderByDesc('attendance_date')
            ->paginate(15);
    }

    public function getAvailableYearsProperty(): array
    {
        $current = (int) now()->year;

        return range($current, $current - 3);
    }

    public function render()
    {
        return view('livewire.attendance.student-detail');
    }
}
