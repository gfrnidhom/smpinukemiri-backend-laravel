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
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.attendance')]
#[Title('Dashboard & Statistik Absensi')]
class Dashboard extends Component
{
    public ?int $filterClassId = null;

    public function getClassesListProperty()
    {
        return Classes::query()->orderBy('name')->get();
    }

    public function getMetricsProperty(): array
    {
        $today = Carbon::today()->toDateString();
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $totalStudents = Student::query()
            ->where('status', 'active')
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->count();

        $todayRecords = StudentAttendance::query()
            ->whereDate('attendance_date', $today)
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->get();

        $todayTotal = $todayRecords->count();
        $todayPresent = $todayRecords->whereIn('status', [
            StudentAttendance::STATUS_HADIR,
            StudentAttendance::STATUS_TERLAMBAT,
        ])->count();
        $todayRate = $todayTotal > 0 ? round(($todayPresent / $todayTotal) * 100, 1) : 0.0;

        $monthRecords = StudentAttendance::query()
            ->whereBetween('attendance_date', [$monthStart, $monthEnd])
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->get();

        $monthTotal = $monthRecords->count();
        $monthHadir = $monthRecords->where('status', StudentAttendance::STATUS_HADIR)->count();
        $monthTerlambat = $monthRecords->where('status', StudentAttendance::STATUS_TERLAMBAT)->count();
        $monthIzin = $monthRecords->where('status', StudentAttendance::STATUS_IZIN)->count();
        $monthSakit = $monthRecords->where('status', StudentAttendance::STATUS_SAKIT)->count();
        $monthAlpha = $monthRecords->where('status', StudentAttendance::STATUS_ALPHA)->count();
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
    }

    public function getTrendProperty(): array
    {
        $endDate = Carbon::today();
        $startDate = $endDate->copy()->subDays(13);

        $grouped = StudentAttendance::query()
            ->whereBetween('attendance_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->get()
            ->groupBy(fn (StudentAttendance $r) => $r->attendance_date->toDateString());

        $days = [];
        $maxTotal = 1;

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $key = $date->toDateString();
            $recs = $grouped->get($key, collect());
            $hadir = $recs->where('status', StudentAttendance::STATUS_HADIR)->count();
            $terlambat = $recs->where('status', StudentAttendance::STATUS_TERLAMBAT)->count();
            $absent = $recs->whereIn('status', [
                StudentAttendance::STATUS_IZIN,
                StudentAttendance::STATUS_SAKIT,
                StudentAttendance::STATUS_ALPHA,
            ])->count();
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
    }

    public function getRecentAttendancesProperty()
    {
        return StudentAttendance::query()
            ->with(['student', 'schoolClass'])
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->orderByDesc('attendance_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
    }

    public function getWeekdayActivityProperty(): array
    {
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $records = StudentAttendance::query()
            ->whereBetween('attendance_date', [$monthStart, $monthEnd])
            ->whereIn('status', [StudentAttendance::STATUS_HADIR, StudentAttendance::STATUS_TERLAMBAT])
            ->when($this->filterClassId, fn ($q) => $q->where('class_id', $this->filterClassId))
            ->get();

        // Carbon dayOfWeek: 0=Sun, 1=Mon, ..., 6=Sat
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
        foreach ($records as $rec) {
            $counts[$rec->attendance_date->dayOfWeek]++;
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
    }

    public function getSchoolOverviewProperty(): array
    {
        if (Auth::user()?->role !== 'admin') {
            return [];
        }

        return [
            'students' => Student::count(),
            'classes' => Classes::count(),
            'teachers' => Teacher::count(),
            'ppdb_total' => RegistrationStudent::count(),
            'ppdb_pending' => RegistrationStudent::where('registration_status', 'Pending')->count(),
            'ppdb_accepted' => RegistrationStudent::where('registration_status', 'Accepted')->count(),
            'posts' => Post::count(),
            'events' => Event::count(),
            'programs' => Program::count(),
            'users' => User::count(),
            'open_periods' => EnrollmentPeriod::where('status', 'Open')->count(),
        ];
    }

    public function render()
    {
        return view('livewire.attendance.dashboard');
    }
}
