<?php

namespace App\Livewire\Attendance;

use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Services\AttendanceAnalyticsService;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.attendance')]
#[Title('Cek Absensi Per Siswa')]
class StudentCheck extends Component
{
    use WithPagination;
    #[Url(as: 'student')]
    public ?int $selectedStudentId = null;

    public ?int $filterClassId = null;
    public string $searchQuery = '';
    public int $selectedYear;
    public string $selectedRange = 'year';
    public ?int $filterMonth = null;
    public ?string $filterStatus = null;

    public function mount(): void
    {
        $this->selectedYear = (int) now()->year;

        if ($this->selectedStudentId) {
            $student = Student::find($this->selectedStudentId);
            if ($student) {
                $this->filterClassId = $student->class_id;
            }
        } else {
            $first = Student::query()->orderBy('first_name')->first();
            if ($first) {
                $this->selectedStudentId = $first->id;
                $this->filterClassId = $first->class_id;
            }
        }
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function getFilteredStudentsProperty()
    {
        return Student::query()
            ->with('classes')
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->when(trim($this->searchQuery) !== '', function ($q) {
                $term = '%' . trim($this->searchQuery) . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('nis', 'like', $term);
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->limit(100)
            ->get();
    }

    public function getSelectedStudentProperty(): ?Student
    {
        return $this->selectedStudentId
            ? Student::with('classes')->find($this->selectedStudentId)
            : null;
    }

    public function getHeatmapProperty(): array
    {
        if (! $this->selectedStudentId) {
            return [];
        }

        return app(AttendanceAnalyticsService::class)->buildStudentHeatmap(
            $this->selectedStudentId,
            $this->selectedYear,
            $this->selectedRange
        );
    }

    public function updated($property): void
    {
        if (in_array($property, ['filterClassId', 'selectedStudentId', 'selectedYear', 'selectedRange', 'filterMonth', 'filterStatus', 'searchQuery'], true)) {
            $this->resetPage();
        }
    }

    public function getHistoryProperty()
    {
        if (! $this->selectedStudentId) {
            return new LengthAwarePaginator([], 0, 15);
        }

        return StudentAttendance::query()
            ->with('recorder')
            ->where('student_id', $this->selectedStudentId)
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
        return view('livewire.attendance.student-check');
    }
}
