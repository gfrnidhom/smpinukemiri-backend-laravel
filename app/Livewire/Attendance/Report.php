<?php

namespace App\Livewire\Attendance;

use App\Models\Classes;
use App\Services\AttendanceAnalyticsService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.attendance')]
#[Title('Laporan Absensi Siswa')]
class Report extends Component
{
    public ?int $selectedClassId = null;
    public string $periodMode = 'month';
    public int $selectedMonth;
    public int $selectedYear;
    public string $startDate;
    public string $endDate;
    public string $activeTab = 'recap';

    public function mount(): void
    {
        $now = Carbon::now();
        $this->selectedMonth = (int) $now->month;
        $this->selectedYear = (int) $now->year;
        $this->startDate = $now->copy()->startOfMonth()->toDateString();
        $this->endDate = $now->copy()->endOfMonth()->toDateString();
    }

    public function getEffectiveDatesProperty(): array
    {
        if ($this->periodMode === 'month') {
            $base = Carbon::create($this->selectedYear, $this->selectedMonth, 1);

            return [
                'start' => $base->copy()->startOfMonth()->toDateString(),
                'end' => $base->copy()->endOfMonth()->toDateString(),
            ];
        }

        return [
            'start' => $this->startDate,
            'end' => $this->endDate,
        ];
    }

    public function getReportProperty(): array
    {
        $dates = $this->effectiveDates;

        return app(AttendanceAnalyticsService::class)->buildPeriodReport(
            $this->selectedClassId ?: null,
            $dates['start'],
            $dates['end']
        );
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function getAvailableYearsProperty(): array
    {
        $current = (int) now()->year;

        return range($current, $current - 3);
    }

    public function getPdfUrlProperty(): string
    {
        $dates = $this->effectiveDates;

        return route('attendance.report-pdf', array_filter([
            'class_id' => $this->selectedClassId,
            'start_date' => $dates['start'],
            'end_date' => $dates['end'],
        ]));
    }

    public function exportCsv(): StreamedResponse
    {
        $report = $this->report;
        $dates = $this->effectiveDates;
        $className = $this->selectedClassId
            ? (Classes::find($this->selectedClassId)?->name ?? 'kelas')
            : 'semua-kelas';

        $fileName = 'laporan-absensi-' . str($className)->slug() . "-{$dates['start']}-sd-{$dates['end']}.csv";

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'No', 'NIS', 'Nama Lengkap', 'Kelas',
                'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha',
                'Total Tercatat', 'Persentase Kehadiran (%)',
            ]);

            foreach ($report['rows'] as $idx => $row) {
                fputcsv($handle, [
                    $idx + 1,
                    $row['nis'],
                    $row['full_name'],
                    $row['class_name'],
                    $row['hadir'],
                    $row['terlambat'],
                    $row['izin'],
                    $row['sakit'],
                    $row['alpha'],
                    $row['total'],
                    $row['percentage'] . '%',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function render()
    {
        return view('livewire.attendance.report');
    }
}
