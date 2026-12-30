<?php

namespace App\Livewire\Attendance;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Services\AttendanceAnalyticsService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.attendance')]
#[Title('Laporan Absensi Siswa')]
class Report extends Component
{
    use WithPagination;
    public ?int $selectedClassId = null;
    public ?int $selectedAcademicYearId = null;
    public string $search = '';
    public string $periodMode = 'month';
    public int $selectedMonth;
    public int $selectedYear;
    public string $startDate;
    public string $endDate;
    public string $activeTab = 'recap';

    public function mount(): void
    {
        Gate::authorize('view-attendance-reports');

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

        $report = app(AttendanceAnalyticsService::class)->buildPeriodReport(
            $this->selectedClassId ?: null,
            $dates['start'],
            $dates['end'],
            null,
            $this->selectedAcademicYearId ?: null
        );

        $term = mb_strtolower(trim($this->search));
        if ($term !== '') {
            $report['rows'] = array_values(array_filter($report['rows'], function (array $row) use ($term): bool {
                return str_contains(mb_strtolower($row['full_name']), $term)
                    || str_contains(mb_strtolower((string) $row['nis']), $term)
                    || str_contains(mb_strtolower((string) $row['class_name']), $term);
            }));
        }

        return $report;
    }

    public function updated($property): void
    {
        if (in_array($property, ['selectedClassId', 'selectedAcademicYearId', 'search', 'periodMode', 'selectedMonth', 'selectedYear', 'startDate', 'endDate'], true)) {
            $this->resetPage();
        }
    }

    public function getPaginatedRowsProperty(): LengthAwarePaginator
    {
        $allRows = $this->report['rows'];
        $perPage = 15;
        $page = $this->getPage();
        $items = array_slice($allRows, ($page - 1) * $perPage, $perPage);

        return new LengthAwarePaginator(
            $items,
            count($allRows),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function getAcademicYearsListProperty()
    {
        return AcademicYear::query()->orderByDesc('is_active')->orderByDesc('start_date')->get();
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
            'academic_year_id' => $this->selectedAcademicYearId,
            'start_date' => $dates['start'],
            'end_date' => $dates['end'],
        ]));
    }

    public function exportCsv(): StreamedResponse
    {
        Gate::authorize('view-attendance-reports');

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

    public function exportExcel(): StreamedResponse
    {
        Gate::authorize('view-attendance-reports');

        $report = $this->report;
        $dates = $this->effectiveDates;
        $className = $this->selectedClassId
            ? (Classes::find($this->selectedClassId)?->name ?? 'kelas')
            : 'Semua Kelas';

        $fileName = 'laporan-absensi-' . str($className)->slug() . "-{$dates['start']}-sd-{$dates['end']}.xls";

        return response()->streamDownload(function () use ($report, $dates, $className) {
            echo "\xEF\xBB\xBF";
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="UTF-8"></head><body>';
            echo '<table border="1" cellpadding="6" cellspacing="0">';
            echo '<tr><th colspan="11" style="background:#046c38;color:#ffffff;font-size:14px;text-align:left;">REKAPITULASI ABSENSI SISWA - SMP ISLAM NURUL ULUM KEMIRI</th></tr>';
            echo '<tr><td colspan="11" style="background:#ecfdf5;font-size:11px;">Kelas: ' . e($className) . ' | Periode: ' . e($dates['start']) . ' s/d ' . e($dates['end']) . '</td></tr>';
            echo '<tr style="background:#fef3c7;font-weight:bold;">'
                . '<th>No</th><th>NIS</th><th>Nama Lengkap</th><th>Kelas</th>'
                . '<th>Hadir</th><th>Terlambat</th><th>Izin</th><th>Sakit</th><th>Alpha</th>'
                . '<th>Total Tercatat</th><th>Kehadiran (%)</th>'
                . '</tr>';

            foreach ($report['rows'] as $idx => $row) {
                echo '<tr>'
                    . '<td>' . ($idx + 1) . '</td>'
                    . '<td style="mso-number-format:\'\\@\';">' . e($row['nis']) . '</td>'
                    . '<td>' . e($row['full_name']) . '</td>'
                    . '<td>' . e($row['class_name']) . '</td>'
                    . '<td>' . (int) $row['hadir'] . '</td>'
                    . '<td>' . (int) $row['terlambat'] . '</td>'
                    . '<td>' . (int) $row['izin'] . '</td>'
                    . '<td>' . (int) $row['sakit'] . '</td>'
                    . '<td>' . (int) $row['alpha'] . '</td>'
                    . '<td>' . (int) $row['total'] . '</td>'
                    . '<td>' . e($row['percentage']) . '%</td>'
                    . '</tr>';
            }

            echo '</table></body></html>';
        }, $fileName, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function render()
    {
        return view('livewire.attendance.report');
    }
}
