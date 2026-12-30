<?php

namespace App\Actions\Students;

use App\Models\Student;
use App\Models\StudentClassHistory;
use Illuminate\Support\Facades\DB;

class PromoteStudentsAction
{
    /**
     * Promote, retain, or graduate a batch of students safely inside a DB transaction.
     * Existing `student_attendances` rows keep their historical `class_id` & `academic_year_id` intact.
     *
     * @param array<int, int> $studentIds
     */
    public function execute(
        array $studentIds,
        string $actionType, // 'promote' | 'retain' | 'graduate'
        ?int $targetClassId = null,
        ?int $fromAcademicYearId = null,
        ?int $toAcademicYearId = null,
        ?string $note = null,
    ): int {
        $result = $this->executeWithSnapshot(
            studentIds: $studentIds,
            actionType: $actionType,
            targetClassId: $targetClassId,
            fromAcademicYearId: $fromAcademicYearId,
            toAcademicYearId: $toAcademicYearId,
            note: $note,
        );

        return $result['processed'];
    }

    /**
     * Execute promotion and return a rollback snapshot so admins can safely undo the last batch.
     *
     * @param array<int, int> $studentIds
     * @return array{processed: int, snapshot: array<int, array<string, mixed>>}
     */
    public function executeWithSnapshot(
        array $studentIds,
        string $actionType,
        ?int $targetClassId = null,
        ?int $fromAcademicYearId = null,
        ?int $toAcademicYearId = null,
        ?string $note = null,
    ): array {
        if (empty($studentIds)) {
            return ['processed' => 0, 'snapshot' => []];
        }

        return DB::transaction(function () use ($studentIds, $actionType, $targetClassId, $fromAcademicYearId, $toAcademicYearId, $note): array {
            $students = Student::query()
                ->whereIn('id', $studentIds)
                ->lockForUpdate()
                ->get();

            $now = now();
            $processed = 0;
            $snapshot = [];

            foreach ($students as $student) {
                $oldClassId = $student->class_id;
                $oldStatus = $student->status;

                $closingStatus = match ($actionType) {
                    'graduate' => StudentClassHistory::STATUS_GRADUATED,
                    'retain' => StudentClassHistory::STATUS_RETAINED,
                    default => StudentClassHistory::STATUS_PROMOTED,
                };

                $activeHistory = StudentClassHistory::query()
                    ->where('student_id', $student->id)
                    ->where('status', StudentClassHistory::STATUS_ACTIVE)
                    ->latest('id')
                    ->first();

                $closedHistoryId = null;
                $previousClosingNote = null;
                $createdClosingHistoryId = null;
                $createdNewHistoryId = null;

                if ($activeHistory) {
                    $closedHistoryId = $activeHistory->id;
                    $previousClosingNote = $activeHistory->note;
                    $activeHistory->update([
                        'status' => $closingStatus,
                        'promoted_at' => $now,
                        'note' => $note ?: $activeHistory->note,
                    ]);
                } else {
                    $closingRow = StudentClassHistory::create([
                        'student_id' => $student->id,
                        'class_id' => $oldClassId,
                        'academic_year_id' => $fromAcademicYearId,
                        'status' => $closingStatus,
                        'promoted_at' => $now,
                        'note' => $note,
                    ]);
                    $createdClosingHistoryId = $closingRow->id;
                }

                if ($actionType === 'graduate') {
                    $student->update([
                        'status' => 'graduated',
                    ]);
                } else {
                    $newClassId = $actionType === 'promote' && $targetClassId
                        ? $targetClassId
                        : $oldClassId;

                    $student->update([
                        'class_id' => $newClassId,
                        'status' => 'active',
                    ]);

                    $newRow = StudentClassHistory::create([
                        'student_id' => $student->id,
                        'class_id' => $newClassId,
                        'academic_year_id' => $toAcademicYearId,
                        'status' => StudentClassHistory::STATUS_ACTIVE,
                        'note' => $note,
                    ]);
                    $createdNewHistoryId = $newRow->id;
                }

                $snapshot[] = [
                    'student_id' => $student->id,
                    'old_class_id' => $oldClassId,
                    'old_status' => $oldStatus,
                    'closed_history_id' => $closedHistoryId,
                    'previous_closing_note' => $previousClosingNote,
                    'created_closing_history_id' => $createdClosingHistoryId,
                    'created_new_history_id' => $createdNewHistoryId,
                ];

                $processed++;
            }

            return [
                'processed' => $processed,
                'snapshot' => $snapshot,
            ];
        });
    }

    /**
     * Roll back a previously executed promotion batch cleanly.
     *
     * @param array<int, array<string, mixed>> $snapshot
     */
    public function rollback(array $snapshot): int
    {
        if (empty($snapshot)) {
            return 0;
        }

        return DB::transaction(function () use ($snapshot): int {
            $restored = 0;

            foreach ($snapshot as $entry) {
                $student = Student::query()->lockForUpdate()->find($entry['student_id'] ?? 0);
                if (! $student) {
                    continue;
                }

                $student->update([
                    'class_id' => $entry['old_class_id'] ?? $student->class_id,
                    'status' => $entry['old_status'] ?? 'active',
                ]);

                if (! empty($entry['created_new_history_id'])) {
                    StudentClassHistory::query()->where('id', $entry['created_new_history_id'])->delete();
                }

                if (! empty($entry['created_closing_history_id'])) {
                    StudentClassHistory::query()->where('id', $entry['created_closing_history_id'])->delete();
                }

                if (! empty($entry['closed_history_id'])) {
                    StudentClassHistory::query()
                        ->where('id', $entry['closed_history_id'])
                        ->update([
                            'status' => StudentClassHistory::STATUS_ACTIVE,
                            'promoted_at' => null,
                            'note' => $entry['previous_closing_note'] ?? null,
                        ]);
                }

                $restored++;
            }

            return $restored;
        });
    }
}
