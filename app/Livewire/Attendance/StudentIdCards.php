<?php

namespace App\Livewire\Attendance;

use App\Models\Classes;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.attendance')]
#[Title('Kartu Pelajar QR Code Siswa')]
class StudentIdCards extends Component
{
    use WithPagination;

    public ?int $filterClassId = null;
    #[Url]
    public string $search = '';
    public ?string $flashMessage = null;

    public function updatedFilterClassId(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        Gate::authorize('manage-id-cards');
    }

    public function generateMissingTokens(): void
    {
        Gate::authorize('manage-id-cards');

        $count = 0;
        Student::query()
            ->whereNull('qr_token')
            ->orWhere('qr_token', '')
            ->chunkById(100, function ($students) use (&$count) {
                foreach ($students as $student) {
                    $student->ensureQrToken();
                    $count++;
                }
            });

        $this->flashMessage = $count > 0
            ? "Berhasil membuat QR Code untuk {$count} siswa."
            : 'Semua siswa sudah memiliki QR Code aktif.';
    }

    public function regenerateToken(int $studentId): void
    {
        Gate::authorize('manage-id-cards');

        $student = Student::find($studentId);
        if (! $student) {
            return;
        }

        $student->qr_token = Student::generateQrToken($student->nis);
        $student->save();

        $this->flashMessage = "QR Code baru untuk {$student->full_name} berhasil diperbarui.";
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function render()
    {
        $students = Student::query()
            ->with('classes')
            ->where('status', 'active')
            ->when($this->filterClassId, fn (Builder $q) => $q->where('class_id', $this->filterClassId))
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
            ->paginate(12);

        foreach ($students as $student) {
            if (empty($student->qr_token)) {
                $student->ensureQrToken();
            }
        }

        return view('livewire.attendance.student-id-cards', [
            'students' => $students,
        ]);
    }
}
