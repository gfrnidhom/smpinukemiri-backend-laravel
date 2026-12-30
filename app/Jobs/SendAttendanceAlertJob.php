<?php

namespace App\Jobs;

use App\Models\StudentAttendance;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Outerweb\Settings\Models\Setting;

class SendAttendanceAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public int $attendanceId)
    {
    }

    public function handle(): void
    {
        $attendance = StudentAttendance::with(['student', 'schoolClass'])->find($this->attendanceId);
        if (! $attendance || ! $attendance->student) {
            return;
        }

        if (! in_array($attendance->status, [StudentAttendance::STATUS_ALPHA, StudentAttendance::STATUS_TERLAMBAT], true)) {
            return;
        }

        $student = $attendance->student;
        $dateText = $attendance->attendance_date->locale('id')->translatedFormat('l, d F Y');
        $timeText = $attendance->check_in_time ? substr((string) $attendance->check_in_time, 0, 5) . ' WIB' : '-';

        $template = $this->settingValue('attendance_wa_template');
        if ($template) {
            $message = str_replace(
                ['{nama}', '{nis}', '{kelas}', '{status}', '{tanggal}', '{jam}'],
                [
                    $student->full_name,
                    $student->nis,
                    $attendance->schoolClass?->name ?? '-',
                    strtoupper($attendance->status_label),
                    $dateText,
                    $timeText,
                ],
                $template
            );
        } else {
            $message = sprintf(
                '[SMP Islam Nurul Ulum Kemiri] Info Absensi: %s (NIS: %s, Kelas: %s) tercatat %s pada %s%s.',
                $student->full_name,
                $student->nis,
                $attendance->schoolClass?->name ?? '-',
                strtoupper($attendance->status_label),
                $dateText,
                $attendance->check_in_time ? ' pukul ' . $timeText : ''
            );
        }

        $waEnabled = $this->settingValue('attendance_wa_enabled') === '1';
        $endpoint = $waEnabled
            ? $this->settingValue('attendance_wa_endpoint')
            : config('services.whatsapp.webhook_url');
        $token = $waEnabled ? $this->settingValue('attendance_wa_token') : null;

        if ($endpoint && $student->phone) {
            $request = Http::timeout(8);
            if ($token) {
                $request = $request->withHeaders(['Authorization' => $token]);
            }

            $request->post($endpoint, [
                'target' => $student->phone,
                'message' => $message,
                'student_id' => $student->id,
                'attendance_id' => $attendance->id,
                'status' => $attendance->status,
            ]);
        }

        Log::info('Attendance alert processed', [
            'attendance_id' => $attendance->id,
            'student_id' => $student->id,
            'status' => $attendance->status,
            'phone' => $student->phone,
            'endpoint_used' => (bool) $endpoint,
            'message' => $message,
        ]);
    }

    protected function settingValue(string $key): ?string
    {
        try {
            if (! Schema::hasTable('settings')) {
                return null;
            }

            $val = Setting::get($key);

            return is_string($val) && trim($val) !== '' ? trim($val) : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
