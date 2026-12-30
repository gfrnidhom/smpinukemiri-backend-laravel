<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\SchoolHeadmaster;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Services\AttendanceAnalyticsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AttendanceReportController extends Controller
{
    public function reportPdf(Request $request, AttendanceAnalyticsService $analytics)
    {
        Gate::authorize('exportReport', StudentAttendance::class);

        $classId = $request->integer('class_id') ?: null;
        $academicYearId = $request->integer('academic_year_id') ?: null;
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $status = $request->input('status') ?: null;

        $report = $analytics->buildPeriodReport($classId, $startDate, $endDate, $status, $academicYearId);
        $className = $classId ? (Classes::find($classId)?->name ?? 'Semua Kelas') : 'Semua Kelas';
        $academicYearLabel = $academicYearId ? (AcademicYear::find($academicYearId)?->label ?? 'Semua Tahun Ajaran') : 'Semua Tahun Ajaran';
        $headmaster = SchoolHeadmaster::query()->latest()->first();
        $logoDataUri = $this->schoolLogoDataUri();

        $pdf = Pdf::loadView('pdf.attendance-report', [
            'report' => $report,
            'className' => $className,
            'academicYearLabel' => $academicYearLabel,
            'startDate' => Carbon::parse($startDate)->locale('id'),
            'endDate' => Carbon::parse($endDate)->locale('id'),
            'headmaster' => $headmaster,
            'logoDataUri' => $logoDataUri,
            'generatedAt' => now()->locale('id'),
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-absensi-' . str($className)->slug() . "-{$startDate}-sd-{$endDate}.pdf";

        return $pdf->stream($filename);
    }

    public function studentPdf(Student $student, Request $request, AttendanceAnalyticsService $analytics)
    {
        Gate::authorize('exportReport', StudentAttendance::class);

        $year = $request->integer('year') ?: (int) now()->year;
        $student->load('classes');

        $records = StudentAttendance::query()
            ->where('student_id', $student->id)
            ->whereYear('attendance_date', $year)
            ->orderBy('attendance_date')
            ->get();

        $stats = $analytics->computeStatsFromCollection($records);
        $headmaster = SchoolHeadmaster::query()->latest()->first();
        $logoDataUri = $this->schoolLogoDataUri();

        $pdf = Pdf::loadView('pdf.student-attendance-recap', [
            'student' => $student,
            'year' => $year,
            'records' => $records,
            'stats' => $stats,
            'headmaster' => $headmaster,
            'logoDataUri' => $logoDataUri,
            'generatedAt' => now()->locale('id'),
        ])->setPaper('a4', 'portrait');

        $filename = 'rekap-absensi-' . str($student->full_name)->slug() . "-{$year}.pdf";

        return $pdf->stream($filename);
    }

    protected function schoolLogoDataUri(): ?string
    {
        $path = public_path('frontend/img/logo_smp.png');
        if (! is_file($path)) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode((string) file_get_contents($path));
    }
}
