<?php

namespace App\Livewire\Attendance;

use App\Models\Classes;
use App\Models\EnrollmentPeriod;
use App\Models\Event;
use App\Models\Post;
use App\Models\Program;
use App\Models\RegistrationStudent;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.attendance')]
#[Title('Dashboard & Statistik Absensi')]
class Dashboard extends Component
{
    use WithPagination;
    public ?int $filterClassId = null;

    protected function cacheKey(string $suffix): string
    {
        $version = StudentAttendance::cacheVersion();
        $classKey = $this->filterClassId ? "c{$this->filterClassId}" : 'all';
        $dateKey = Carbon::today()->toDateString();

        return "attendance.v{$version}.{$dateKey}.{$classKey}.{$suffix}";
    }

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function getMetricsProperty(): array
    {
        return Cache::remember($this->cacheKey('metrics'), now()->addMinutes(5), function (): array {
            $today = Carbon::today()->toDateString();
            $monthStart = Carbon::now()->startOfMonth()->toDateString();
            $monthEnd = Carbon::now()->endOfMonth()->toDateString();

            $totalStudents = Student::query()
                ->where('status', 'active')
                ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
                ->count();

            $todayCounts = StudentAttendance::query()
                ->whereDate('attendance_date', $today)
                ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $todayTotal = (int) $todayCounts->sum();
            $todayPresent = (int) ($todayCounts[StudentAttendance::STATUS_HADIR] ?? 0)
                + (int) ($todayCounts[StudentAttendance::STATUS_TERLAMBAT] ?? 0);
            $todayRate = $todayTotal > 0 ? round(($todayPresent / $todayTotal) * 100, 1) : 0.0;

            $monthCounts = StudentAttendance::query()
                ->whereBetween('attendance_date', [$monthStart, $monthEnd])
                ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $monthHadir = (int) ($monthCounts[StudentAttendance::STATUS_HADIR] ?? 0);
            $monthTerlambat = (int) ($monthCounts[StudentAttendance::STATUS_TERLAMBAT] ?? 0);
            $monthIzin = (int) ($monthCounts[StudentAttendance::STATUS_IZIN] ?? 0);
            $monthSakit = (int) ($monthCounts[StudentAttendance::STATUS_SAKIT] ?? 0);
            $monthAlpha = (int) ($monthCounts[StudentAttendance::STATUS_ALPHA] ?? 0);
            $monthTotal = $monthHadir + $monthTerlambat + $monthIzin + $monthSakit + $monthAlpha;
            $monthRate = $monthTotal > 0 ? round((($monthHadir + $monthTerlambat) / $monthTotal) * 100, 1) : 0.0;

            return [
                'total_students' => $totalStudents,
                'today_present' => $todayPresent,
                'today_total' => $todayTotal,
                'today_rate' => $todayRate,
                'month_total' => $monthTotal,
                'month_hadir' => $monthHadir,
                'month_terlambat' => $monthTerlambat,
                'month_izin' => $monthIzin,
                'month_sakit' => $monthSakit,
                'month_alpha' => $monthAlpha,
                'month_rate' => $monthRate,
            ];
        });
    }

    public function getTrendProperty(): array
    {
        return Cache::remember($this->cacheKey('trend14'), now()->addMinutes(5), function (): array {
            $endDate = Carbon::today();
            $startDate = $endDate->copy()->subDays(13);

            $rows = StudentAttendance::query()
                ->whereBetween('attendance_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
                ->selectRaw('DATE(attendance_date) as date_key, status, COUNT(*) as total')
                ->groupBy('date_key', 'status')
                ->get();

            $byDate = [];
            foreach ($rows as $row) {
                $byDate[$row->date_key][$row->status] = (int) $row->total;
            }

            $days = [];
            $maxTotal = 1;

            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $key = $date->toDateString();
                $map = $byDate[$key] ?? [];
                $hadir = (int) ($map[StudentAttendance::STATUS_HADIR] ?? 0);
                $terlambat = (int) ($map[StudentAttendance::STATUS_TERLAMBAT] ?? 0);
                $absent = (int) ($map[StudentAttendance::STATUS_IZIN] ?? 0)
                    + (int) ($map[StudentAttendance::STATUS_SAKIT] ?? 0)
                    + (int) ($map[StudentAttendance::STATUS_ALPHA] ?? 0);
                $total = $hadir + $terlambat + $absent;

                if ($total > $maxTotal) {
                    $maxTotal = $total;
                }

                $days[] = [
                    'date' => $key,
                    'label' => $date->format('d/m'),
                    'full_date' => $date->translatedFormat('l, d M Y'),
                    'hadir' => $hadir,
                    'terlambat' => $terlambat,
                    'absent' => $absent,
                    'total' => $total,
                ];
            }

            return [
                'days' => $days,
                'max' => $maxTotal,
            ];
        });
    }

    public function getWeekdayActivityProperty(): array
    {
        return Cache::remember($this->cacheKey('weekdays'), now()->addMinutes(5), function (): array {
            $monthStart = Carbon::now()->startOfMonth()->toDateString();
            $monthEnd = Carbon::now()->endOfMonth()->toDateString();

            $dailyTotals = StudentAttendance::query()
                ->whereBetween('attendance_date', [$monthStart, $monthEnd])
                ->whereIn('status', [StudentAttendance::STATUS_HADIR, StudentAttendance::STATUS_TERLAMBAT])
                ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
                ->selectRaw('DATE(attendance_date) as date_key, COUNT(*) as total')
                ->groupBy('date_key')
                ->get();

            $labels = [
                0 => 'Min',
                1 => 'Sen',
                2 => 'Sel',
                3 => 'Rab',
                4 => 'Kam',
                5 => 'Jum',
                6 => 'Sab',
            ];

            $counts = array_fill(0, 7, 0);
            foreach ($dailyTotals as $row) {
                $dow = Carbon::parse($row->date_key)->dayOfWeek;
                $counts[$dow] += (int) $row->total;
            }

            $max = max($counts) ?: 1;
            $peakDay = array_keys($counts, max($counts))[0] ?? 1;

            $items = [];
            foreach ([0, 1, 2, 3, 4, 5, 6] as $dow) {
                $items[] = [
                    'label' => $labels[$dow],
                    'count' => $counts[$dow],
                    'height' => $counts[$dow] > 0 ? max(18, (int) round(($counts[$dow] / $max) * 100)) : 14,
                    'is_peak' => $counts[$dow] > 0 && $dow === $peakDay,
                ];
            }

            return $items;
        });
    }

    public function getSchoolOverviewProperty(): array
    {
        if (! Auth::user()?->isAdmin()) {
            return [];
        }

        return Cache::remember('admin.school_overview.v1', now()->addMinutes(5), function (): array {
            $ppdbCounts = RegistrationStudent::query()
                ->selectRaw('registration_status, COUNT(*) as total')
                ->groupBy('registration_status')
                ->pluck('total', 'registration_status');

            return [
                'students' => Student::count(),
                'classes' => Classes::count(),
                'teachers' => Teacher::count(),
                'ppdb_total' => (int) $ppdbCounts->sum(),
                'ppdb_pending' => (int) ($ppdbCounts['Pending'] ?? 0),
                'ppdb_accepted' => (int) ($ppdbCounts['Accepted'] ?? 0),
                'posts' => Post::count(),
                'events' => Event::count(),
                'programs' => Program::count(),
                'users' => User::count(),
                'open_periods' => EnrollmentPeriod::where('status', 'Open')->count(),
            ];
        });
    }

    public function updatedFilterClassId(): void
    {
        $this->resetPage();
    }

    public function getRecentAttendancesProperty()
    {
        return StudentAttendance::query()
            ->with(['student', 'schoolClass'])
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->orderByDesc('attendance_date')
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.attendance.dashboard');
    }
}
