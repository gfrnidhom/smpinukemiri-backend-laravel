<?php

namespace App\Actions\Attendance;

use App\Jobs\SendAttendanceAlertJob;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Outerweb\Settings\Models\Setting;

class RecordQrAttendanceAction
{
    /**
     * Record a student's check-in or check-out attendance from a QR token or NIS.
     * Reusable across Livewire, REST API, and CLI.
     *
     * @return array{
     *     type: 'success'|'warning'|'error',
     *     tone: 'success'|'warning'|'error',
     *     title: string,
     *     message: string,
     *     student_name: ?string,
     *     nis: ?string,
     *     class_name: ?string,
     *     status_label: ?string,
     *     time: string,
     *     attendance_id: ?int
     * }
     */
    public static function resolveLateThreshold(): string
    {
        try {
            if (! Schema::hasTable('settings')) {
                return '07:15';
            }

            $checkIn = trim((string) (Setting::get('attendance_check_in_time') ?: '07:00'));
            $tolerance = max(0, (int) (Setting::get('attendance_late_tolerance_minutes') ?? 15));

            return Carbon::createFromFormat('H:i', substr($checkIn, 0, 5))
                ->addMinutes($tolerance)
                ->format('H:i');
        } catch (\Throwable) {
            return '07:15';
        }
    }

    public function execute(
        string $rawCode,
        string $scanMode = 'check_in',
        ?string $attendanceDate = null,
        ?string $lateThreshold = null,
        ?int $recordedBy = null,
        ?Carbon $now = null,
    ): array {
        $lateThreshold = $lateThreshold ?: self::resolveLateThreshold();
        $code = trim($rawCode);
        $clock = $now ?? now();
        $date = $attendanceDate ?: $clock->toDateString();
        $nowTime = $clock->format('H:i:s');
        $nowShort = $clock->format('H:i');

        if ($code === '') {
            return $this->response('error', 'Kode Kosong', 'Silakan scan QR Code atau masukkan NIS siswa.', null, $nowTime);
        }

        $student = Student::query()
            ->with('classes')
            ->where(function ($q) use ($code) {
                $q->where('qr_token', $code)
                    ->orWhere('nis', $code);
            })
            ->first();

        if (! $student) {
            return $this->response(
                'error',
                'QR Code Tidak Dikenali',
                "Kode \"{$code}\" tidak cocok dengan siswa mana pun.",
                null,
                $nowTime
            );
        }

        if ($student->status !== 'active') {
            return $this->response(
                'error',
                'Siswa Tidak Aktif',
                "{$student->full_name} berstatus tidak aktif.",
                $student,
                $nowTime,
                'Nonaktif'
            );
        }

        $existing = StudentAttendance::query()
            ->where('student_id', $student->id)
            ->whereDate('attendance_date', $date)
            ->first();

        $activeYearId = AcademicYear::active()?->id;

        if ($scanMode === 'check_out') {
            if (! $existing) {
                $existing = StudentAttendance::create([
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'academic_year_id' => $activeYearId,
                    'attendance_date' => $date,
                    'status' => StudentAttendance::STATUS_HADIR,
                    'check_in_time' => $nowTime,
                    'check_out_time' => $nowTime,
                    'note' => 'Absen pulang via QR Code',
                    'recorded_by' => $recordedBy,
                ]);
            } else {
                $existing->update([
                    'check_out_time' => $nowTime,
                    'recorded_by' => $recordedBy,
                ]);
            }

            return $this->response(
                'success',
                'Absen Pulang Tercatat',
                "Jam pulang berhasil disimpan pada {$nowShort} WIB.",
                $student,
                $nowShort,
                'Pulang',
                $existing->id
            );
        }

        // Mode: check_in
        if ($existing && in_array($existing->status, [StudentAttendance::STATUS_HADIR, StudentAttendance::STATUS_TERLAMBAT], true)) {
            $recordedTime = $existing->check_in_time ? substr((string) $existing->check_in_time, 0, 5) : '-';

            return $this->response(
                'warning',
                'Sudah Absen Masuk Hari Ini',
                "{$student->full_name} sudah tercatat {$existing->status_label} pada pukul {$recordedTime}.",
                $student,
                $recordedTime,
                $existing->status_label,
                $existing->id
            );
        }

        $threshold = Carbon::createFromFormat('H:i', $lateThreshold);
        $currentHm = Carbon::createFromFormat('H:i', $nowShort);
        $isLate = $currentHm->gt($threshold);

        $status = $isLate ? StudentAttendance::STATUS_TERLAMBAT : StudentAttendance::STATUS_HADIR;
        $note = $isLate ? "Scan QR terlambat (batas {$lateThreshold})" : 'Scan QR tepat waktu';

        $attendance = StudentAttendance::updateOrCreate(
            [
                'student_id' => $student->id,
                'attendance_date' => $date,
            ],
            [
                'class_id' => $student->class_id,
                'academic_year_id' => $activeYearId,
                'status' => $status,
                'check_in_time' => $nowTime,
                'note' => $note,
                'recorded_by' => $recordedBy,
            ]
        );

        if ($isLate) {
            SendAttendanceAlertJob::dispatch($attendance->id);
        }

        return $this->response(
            $isLate ? 'warning' : 'success',
            $isLate ? 'Absen Masuk (Terlambat)' : 'Absen Masuk Berhasil',
            $isLate
                ? "Tercatat terlambat pada {$nowShort} WIB (batas {$lateThreshold})."
                : "Tercatat hadir tepat waktu pada {$nowShort} WIB.",
            $student,
            $nowShort,
            $isLate ? 'Terlambat' : 'Hadir',
            $attendance->id
        );
    }

    protected function response(
        string $type,
        string $title,
        string $message,
        ?Student $student,
        string $time,
        ?string $statusLabel = null,
        ?int $attendanceId = null,
    ): array {
        return [
            'type' => $type,
            'tone' => $type,
            'title' => $title,
            'message' => $message,
            'student_name' => $student?->full_name,
            'nis' => $student?->nis,
            'class_name' => $student ? ($student->classes?->name ?? '-') : null,
            'status_label' => $statusLabel,
            'time' => $time,
            'attendance_id' => $attendanceId,
        ];
    }
}
