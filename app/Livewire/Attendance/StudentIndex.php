<?php

namespace App\Livewire\Attendance;

use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.attendance')]
#[Title('Data & Detail Siswa')]
class StudentIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $filterClassId = null;
    public ?string $filterStatus = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterClassId(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function render()
    {
        $students = Student::query()
            ->with('classes')
            ->withCount([
                'attendances',
                'attendances as present_count' => fn (Builder $q) => $q->whereIn('status', [
                    StudentAttendance::STATUS_HADIR,
                    StudentAttendance::STATUS_TERLAMBAT,
                ]),
                'attendances as alpha_count' => fn (Builder $q) => $q->where('status', StudentAttendance::STATUS_ALPHA),
            ])
            ->when($this->filterClassId, fn (Builder $q) => $q->where('class_id', $this->filterClassId))
            ->when($this->filterStatus, fn (Builder $q) => $q->where('status', $this->filterStatus))
            ->when(trim($this->search) !== '', function (Builder $q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function (Builder $inner) use ($term) {
                    $inner->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('nis', 'like', $term);
                });
            })
            ->orderBy('class_id')
            ->orderBy('first_name')
            ->paginate(15);

        return view('livewire.attendance.student-index', [
            'students' => $students,
        ]);
    }
}
