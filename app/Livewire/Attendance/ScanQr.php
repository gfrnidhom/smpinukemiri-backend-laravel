<?php

namespace App\Livewire\Attendance;

use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.attendance')]
#[Title('Scan QR Absensi Siswa')]
class ScanQr extends Component
{
    public string $scanMode = 'check_in'; // 'check_in' or 'check_out'
    public string $attendanceDate;
    public string $lateThreshold = '07:15';
    public string $manualCode = '';

    /**
     * @var array{
     *     type: string,
     *     title: string,
     *     message: string,
     *     student_name: ?string,
     *     nis: ?string,
     *     class_name: ?string,
     *     status_label: ?string,
     *     time: ?string
     * }|null
     */
    public ?array $lastResult = null;

    public function mount(): void
    {
        $this->attendanceDate = now()->toDateString();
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
        $code = trim($rawCode);
        if ($code === '') {
            return;
        }

        $student = Student::query()
            ->with('classes')
            ->where(function ($q) use ($code) {
                $q->where('qr_token', $code)
                    ->orWhere('nis', $code);
            })
            ->first();

        if (! $student) {
            $this->lastResult = [
                'type' => 'error',
                'title' => 'QR Code Tidak Dikenali',
                'message' => "Kode \"{$code}\" tidak cocok dengan siswa mana pun.",
                'student_name' => null,
                'nis' => null,
                'class_name' => null,
                'status_label' => null,
                'time' => now()->format('H:i:s'),
            ];
            $this->dispatch('qr-scan-feedback', tone: 'error');

            return;
        }

        if ($student->status !== 'active') {
            $this->lastResult = [
                'type' => 'error',
                'title' => 'Siswa Tidak Aktif',
                'message' => "{$student->full_name} berstatus tidak aktif.",
                'student_name' => $student->full_name,
                'nis' => $student->nis,
                'class_name' => $student->classes?->name ?? '-',
                'status_label' => 'Nonaktif',
                'time' => now()->format('H:i:s'),
            ];
            $this->dispatch('qr-scan-feedback', tone: 'error');

            return;
        }

        $nowTime = now()->format('H:i:s');
        $nowShort = now()->format('H:i');

        $existing = StudentAttendance::query()
            ->where('student_id', $student->id)
            ->whereDate('attendance_date', $this->attendanceDate)
            ->first();

        if ($this->scanMode === 'check_out') {
            if (! $existing) {
                $existing = StudentAttendance::create([
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'attendance_date' => $this->attendanceDate,
                    'status' => StudentAttendance::STATUS_HADIR,
                    'check_in_time' => $nowTime,
                    'check_out_time' => $nowTime,
                    'note' => 'Absen pulang via QR Code',
                    'recorded_by' => Auth::id(),
                ]);
            } else {
                $existing->update([
                    'check_out_time' => $nowTime,
                    'recorded_by' => Auth::id(),
                ]);
            }

            $this->lastResult = [
                'type' => 'success',
                'title' => 'Absen Pulang Tercatat',
                'message' => "Jam pulang berhasil disimpan pada {$nowShort} WIB.",
                'student_name' => $student->full_name,
                'nis' => $student->nis,
                'class_name' => $student->classes?->name ?? '-',
                'status_label' => 'Pulang',
                'time' => $nowShort,
            ];
            $this->dispatch('qr-scan-feedback', tone: 'success');

            return;
        }

        // Mode: check_in
        if ($existing && in_array($existing->status, [StudentAttendance::STATUS_HADIR, StudentAttendance::STATUS_TERLAMBAT], true)) {
            $recordedTime = $existing->check_in_time ? substr((string) $existing->check_in_time, 0, 5) : '-';
            $this->lastResult = [
                'type' => 'warning',
                'title' => 'Sudah Absen Masuk Hari Ini',
                'message' => "{$student->full_name} sudah tercatat {$existing->status_label} pada pukul {$recordedTime}.",
                'student_name' => $student->full_name,
                'nis' => $student->nis,
                'class_name' => $student->classes?->name ?? '-',
                'status_label' => $existing->status_label,
                'time' => $recordedTime,
            ];
            $this->dispatch('qr-scan-feedback', tone: 'warning');

            return;
        }

        $threshold = Carbon::createFromFormat('H:i', $this->lateThreshold);
        $currentHm = Carbon::createFromFormat('H:i', $nowShort);
        $isLate = $currentHm->gt($threshold);

        $status = $isLate ? StudentAttendance::STATUS_TERLAMBAT : StudentAttendance::STATUS_HADIR;
        $note = $isLate ? "Scan QR terlambat (batas {$this->lateThreshold})" : 'Scan QR tepat waktu';

        StudentAttendance::updateOrCreate(
            [
                'student_id' => $student->id,
                'attendance_date' => $this->attendanceDate,
            ],
            [
                'class_id' => $student->class_id,
                'status' => $status,
                'check_in_time' => $nowTime,
                'note' => $note,
                'recorded_by' => Auth::id(),
            ]
        );

        $this->lastResult = [
            'type' => $isLate ? 'warning' : 'success',
            'title' => $isLate ? 'Absen Masuk (Terlambat)' : 'Absen Masuk Berhasil',
            'message' => $isLate
                ? "Tercatat terlambat pada {$nowShort} WIB (batas {$this->lateThreshold})."
                : "Tercatat hadir tepat waktu pada {$nowShort} WIB.",
            'student_name' => $student->full_name,
            'nis' => $student->nis,
            'class_name' => $student->classes?->name ?? '-',
            'status_label' => $isLate ? 'Terlambat' : 'Hadir',
            'time' => $nowShort,
        ];
        $this->dispatch('qr-scan-feedback', tone: $isLate ? 'warning' : 'success');
    }

    public function getTodayStatsProperty(): array
    {
        $records = StudentAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->get();

        return [
            'total' => $records->count(),
            'hadir' => $records->where('status', StudentAttendance::STATUS_HADIR)->count(),
            'terlambat' => $records->where('status', StudentAttendance::STATUS_TERLAMBAT)->count(),
            'pulang' => $records->whereNotNull('check_out_time')->count(),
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

    public function render()
    {
        return view('livewire.attendance.scan-qr');
    }
}
