<?php

namespace App\Livewire\Attendance;

use App\Actions\Attendance\FinalizeDailyAlphaAction;
use App\Actions\Attendance\RecordQrAttendanceAction;
use App\Models\SchoolHoliday;
use App\Models\StudentAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Outerweb\Settings\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.attendance')]
#[Title('Scan QR Absensi Siswa')]
class ScanQr extends Component
{
    public string $scanMode = 'check_in';
    public string $attendanceDate;
    public string $lateThreshold = '07:15';
    public string $manualCode = '';
    public ?array $lastResult = null;

    public ?string $flashMessage = null;

    public function mount(): void
    {
        $this->authorize('scan', StudentAttendance::class);
        $this->attendanceDate = now()->toDateString();
        $this->lateThreshold = RecordQrAttendanceAction::resolveLateThreshold();
    }

    public function finalizeTodayAlpha(): void
    {
        Gate::authorize('finalize-daily-alpha');

        $result = app(FinalizeDailyAlphaAction::class)->execute(
            date: $this->attendanceDate,
            classId: null,
            recordedBy: Auth::id(),
        );

        if ($result['skipped_holiday']) {
            $this->flashMessage = "Dilewati: Tanggal ini adalah hari libur ({$result['holiday_name']}).";

            return;
        }

        $this->flashMessage = $result['marked'] > 0
            ? "Finalisasi Auto-Alpa selesai: {$result['marked']} siswa yang belum scan hari ini ditandai Alpa."
            : 'Seluruh siswa aktif sudah memiliki catatan kehadiran untuk tanggal ini.';
    }

    public function getCurrentHolidayProperty(): ?string
    {
        $carbon = \Carbon\Carbon::parse($this->attendanceDate);
        if ($carbon->isSunday()) {
            return 'Hari Minggu (Libur Pekanan)';
        }

        return SchoolHoliday::findByDate($this->attendanceDate)?->name;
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
        $this->authorize('scan', StudentAttendance::class);

        $result = app(RecordQrAttendanceAction::class)->execute(
            rawCode: $rawCode,
            scanMode: $this->scanMode,
            attendanceDate: $this->attendanceDate,
            lateThreshold: $this->lateThreshold,
            recordedBy: Auth::id(),
        );

        $this->lastResult = $result;
        $this->dispatch('qr-scan-feedback', tone: $result['tone']);
    }

    public function getTodayStatsProperty(): array
    {
        $statusCounts = StudentAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pulang = StudentAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->whereNotNull('check_out_time')
            ->count();

        return [
            'total' => (int) $statusCounts->sum(),
            'hadir' => (int) ($statusCounts[StudentAttendance::STATUS_HADIR] ?? 0),
            'terlambat' => (int) ($statusCounts[StudentAttendance::STATUS_TERLAMBAT] ?? 0),
            'pulang' => $pulang,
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
