<?php

namespace App\Livewire\Attendance;

use App\Actions\Students\PromoteStudentsAction;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentClassHistory;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.attendance')]
#[Title('Kenaikan Kelas & Kelulusan Siswa')]
class ClassPromotion extends Component
{
    use WithPagination;
    public ?int $sourceClassId = null;
    public ?int $targetClassId = null;
    public ?int $fromAcademicYearId = null;
    public ?int $toAcademicYearId = null;
    public string $actionType = 'promote'; // promote, retain, graduate
    public string $note = '';
    public bool $confirmTargetOccupied = false;

    /** @var array<int, int|string> */
    public array $selectedStudents = [];
    public ?string $flashMessage = null;

    /** @var array<int, array<string, mixed>> */
    public array $lastBatchSnapshot = [];
    public ?string $lastBatchLabel = null;

    public function mount(): void
    {
        Gate::authorize('manage-class-promotion');

        // Default to highest class first (e.g. IX before VIII before VII) to encourage safe top-down order
        $this->sourceClassId = Classes::query()->orderByDesc('name')->value('id');
        $activeYear = AcademicYear::active();
        $this->fromAcademicYearId = $activeYear?->id;
        $this->toAcademicYearId = $activeYear?->id;
        $this->selectAllInSourceClass();
    }

    public function updatedSourceClassId(): void
    {
        $this->flashMessage = null;
        $this->confirmTargetOccupied = false;
        $this->resetPage();
        $this->selectAllInSourceClass();
    }

    public function updatedTargetClassId(): void
    {
        $this->confirmTargetOccupied = false;
    }

    public function updatedToAcademicYearId(): void
    {
        $this->confirmTargetOccupied = false;
        $this->selectAllInSourceClass();
    }

    public function selectAllInSourceClass(): void
    {
        if (! $this->sourceClassId) {
            $this->selectedStudents = [];

            return;
        }

        $lockedIds = $this->alreadyProcessedStudentIds;

        $this->selectedStudents = Student::query()
            ->where('class_id', $this->sourceClassId)
            ->where('status', 'active')
            ->when(! empty($lockedIds), fn ($q) => $q->whereNotIn('id', $lockedIds))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();
    }

    public function clearSelection(): void
    {
        $this->selectedStudents = [];
    }

    public function processPromotion(): void
    {
        Gate::authorize('manage-class-promotion');

        $rules = [
            'sourceClassId' => ['required', 'integer'],
            'actionType' => ['required', 'in:promote,retain,graduate'],
            'selectedStudents' => ['required', 'array', 'min:1'],
        ];

        if ($this->actionType === 'promote') {
            $rules['targetClassId'] = ['required', 'integer', 'different:sourceClassId'];
        }

        $this->validate($rules, [
            'selectedStudents.required' => 'Pilih minimal 1 siswa yang belum diproses.',
            'targetClassId.required' => 'Pilih kelas tujuan terlebih dahulu.',
            'targetClassId.different' => 'Kelas tujuan harus berbeda dengan kelas asal.',
        ]);

        // Layer 1 Guard: Strip any already-processed students on promote/retain so double-jumping classes is impossible
        $lockedIds = $this->alreadyProcessedStudentIds;
        $selectedIds = array_map('intval', $this->selectedStudents);
        $eligibleIds = $this->actionType === 'graduate'
            ? array_values($selectedIds)
            : array_values(array_diff($selectedIds, $lockedIds));

        if (empty($eligibleIds)) {
            $this->addError('selectedStudents', 'Semua siswa terpilih sudah diproses pada gelombang kenaikan kelas ini.');

            return;
        }

        // Layer 2 Guard: Warn & require confirmation if target class still holds unprocessed students
        if ($this->actionType === 'promote' && $this->targetClassOccupiedCount > 0 && ! $this->confirmTargetOccupied) {
            $this->addError(
                'targetClassId',
                "Kelas tujuan masih memiliki {$this->targetClassOccupiedCount} siswa lama yang belum diproses. Centang konfirmasi penggabungan di bawah jika Anda yakin, atau proses kelas yang lebih tinggi terlebih dahulu."
            );

            return;
        }

        $result = app(PromoteStudentsAction::class)->executeWithSnapshot(
            studentIds: $eligibleIds,
            actionType: $this->actionType,
            targetClassId: $this->targetClassId,
            fromAcademicYearId: $this->fromAcademicYearId,
            toAcademicYearId: $this->toAcademicYearId,
            note: trim($this->note) ?: null,
        );

        $count = $result['processed'];
        $this->lastBatchSnapshot = $result['snapshot'];

        $actionLabel = match ($this->actionType) {
            'graduate' => 'diluluskan (Alumni)',
            'retain' => 'dicatat tinggal kelas',
            default => 'dinaikkan ke kelas tujuan',
        };

        $this->lastBatchLabel = "{$count} siswa ({$actionLabel})";
        $this->flashMessage = "Berhasil memproses {$count} siswa ({$actionLabel}). Riwayat kelas & absensi lama tetap tersimpan aman.";
        $this->note = '';
        $this->confirmTargetOccupied = false;
        $this->selectAllInSourceClass();
    }

    public function rollbackLastBatch(): void
    {
        Gate::authorize('manage-class-promotion');

        if (empty($this->lastBatchSnapshot)) {
            return;
        }

        $restored = app(PromoteStudentsAction::class)->rollback($this->lastBatchSnapshot);
        $this->lastBatchSnapshot = [];
        $this->lastBatchLabel = null;
        $this->flashMessage = "Berhasil membatalkan proses terakhir: {$restored} siswa dikembalikan ke kelas & status semula.";
        $this->selectAllInSourceClass();
    }

    /**
     * IDs of students currently in sourceClassId who were ALREADY promoted/retained into this class
     * during the current promotion wave (prevents 7 -> 8 -> 9 accidental double-jump on Select All).
     *
     * @return array<int, int>
     */
    public function getAlreadyProcessedStudentIdsProperty(): array
    {
        if (! $this->sourceClassId) {
            return [];
        }

        $studentIds = Student::query()
            ->where('class_id', $this->sourceClassId)
            ->where('status', 'active')
            ->pluck('id');

        if ($studentIds->isEmpty()) {
            return [];
        }

        // Case A: Moving into a distinct target Academic Year — anyone whose active history is already in that target year is locked.
        if ($this->toAcademicYearId && $this->fromAcademicYearId && $this->toAcademicYearId !== $this->fromAcademicYearId) {
            return StudentClassHistory::query()
                ->whereIn('student_id', $studentIds)
                ->where('class_id', $this->sourceClassId)
                ->where('academic_year_id', $this->toAcademicYearId)
                ->where('status', StudentClassHistory::STATUS_ACTIVE)
                ->pluck('student_id')
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        // Case B: Same or unspecified Academic Year — anyone who was just promoted/retained into this class in the last 30 days is locked.
        $recentlyMovedIds = StudentClassHistory::query()
            ->whereIn('student_id', $studentIds)
            ->whereIn('status', [StudentClassHistory::STATUS_PROMOTED, StudentClassHistory::STATUS_RETAINED])
            ->where('promoted_at', '>=', now()->subDays(30))
            ->pluck('student_id')
            ->unique();

        if ($recentlyMovedIds->isEmpty()) {
            return [];
        }

        return StudentClassHistory::query()
            ->whereIn('student_id', $recentlyMovedIds)
            ->where('class_id', $this->sourceClassId)
            ->where('status', StudentClassHistory::STATUS_ACTIVE)
            ->pluck('student_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    public function getTargetClassOccupiedCountProperty(): int
    {
        if ($this->actionType !== 'promote' || ! $this->targetClassId || $this->targetClassId === $this->sourceClassId) {
            return 0;
        }

        $targetStudentIds = Student::query()
            ->where('class_id', $this->targetClassId)
            ->where('status', 'active')
            ->pluck('id');

        if ($targetStudentIds->isEmpty()) {
            return 0;
        }

        // Count students in target class who have NOT yet been promoted into this wave
        $alreadyInWave = StudentClassHistory::query()
            ->whereIn('student_id', $targetStudentIds)
            ->whereIn('status', [StudentClassHistory::STATUS_PROMOTED, StudentClassHistory::STATUS_RETAINED])
            ->where('promoted_at', '>=', now()->subDays(30))
            ->pluck('student_id')
            ->unique();

        return $targetStudentIds->diff($alreadyInWave)->count();
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function getAcademicYearsListProperty()
    {
        return AcademicYear::query()->orderByDesc('is_active')->orderByDesc('start_date')->get();
    }

    public function getSourceStudentsProperty()
    {
        if (! $this->sourceClassId) {
            return collect();
        }

        return Student::query()
            ->with('classes')
            ->where('class_id', $this->sourceClassId)
            ->where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    public function getPaginatedSourceStudentsProperty()
    {
        if (! $this->sourceClassId) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
        }

        return Student::query()
            ->with('classes')
            ->where('class_id', $this->sourceClassId)
            ->where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.attendance.class-promotion');
    }
}
