<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\SchoolHeadmaster;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Services\AttendanceAnalyticsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceReportController extends Controller
{
    public function reportPdf(Request $request, AttendanceAnalyticsService $analytics)
    {
        abort_unless(Auth::check() && in_array(Auth::user()->role, ['admin', 'teacher'], true), 403);

        $classId = $request->integer('class_id') ?: null;
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $status = $request->input('status') ?: null;

        $report = $analytics->buildPeriodReport($classId, $startDate, $endDate, $status);
        $className = $classId ? (Classes::find($classId)?->name ?? 'Semua Kelas') : 'Semua Kelas';
        $headmaster = SchoolHeadmaster::query()->latest()->first();

        $pdf = Pdf::loadView('pdf.attendance-report', [
            'report' => $report,
            'className' => $className,
            'startDate' => Carbon::parse($startDate),
            'endDate' => Carbon::parse($endDate),
            'headmaster' => $headmaster,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-absensi-' . str($className)->slug() . "-{$startDate}-sd-{$endDate}.pdf";

        return $pdf->stream($filename);
    }

    public function studentPdf(Student $student, Request $request, AttendanceAnalyticsService $analytics)
    {
        abort_unless(Auth::check() && in_array(Auth::user()->role, ['admin', 'teacher'], true), 403);

        $year = $request->integer('year') ?: (int) now()->year;
        $student->load('classes');

        $records = StudentAttendance::query()
            ->where('student_id', $student->id)
            ->whereYear('attendance_date', $year)
            ->orderBy('attendance_date')
            ->get();

        $stats = $analytics->computeStatsFromCollection($records);
        $headmaster = SchoolHeadmaster::query()->latest()->first();

        $pdf = Pdf::loadView('pdf.student-attendance-recap', [
            'student' => $student,
            'year' => $year,
            'records' => $records,
            'stats' => $stats,
            'headmaster' => $headmaster,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = 'rekap-absensi-' . str($student->full_name)->slug() . "-{$year}.pdf";

        return $pdf->stream($filename);
    }
}
