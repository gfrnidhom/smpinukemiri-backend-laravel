<?php

use App\Livewire\Attendance\ClassPromotion;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentClassHistory;
use App\Models\User;
use App\Services\AttendanceAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('promotes students to a new class while preserving historical attendance and class history', function () {
    $admin = User::factory()->create(['username' => 'adm_promo', 'role' => User::ROLE_ADMIN]);
    $this->actingAs($admin);

    $class7 = Classes::create(['name' => 'VII A', 'description' => 'Kelas 7']);
    $class8 = Classes::create(['name' => 'VIII A', 'description' => 'Kelas 8']);

    $ayOld = AcademicYear::create([
        'name' => '2025/2026',
        'semester' => 'Genap',
        'start_date' => '2026-01-01',
        'end_date' => '2026-06-30',
        'is_active' => false,
    ]);
    $ayNew = AcademicYear::create([
        'name' => '2026/2027',
        'semester' => 'Ganjil',
        'start_date' => '2026-07-01',
        'end_date' => '2026-12-31',
        'is_active' => true,
    ]);

    $student = Student::create([
        'first_name' => 'Rizki',
        'last_name' => 'Maulana',
        'nis' => '20250101',
        'class_id' => $class7->id,
        'status' => 'active',
    ]);

    // Historical attendance in VII A
    $oldAtt = StudentAttendance::create([
        'student_id' => $student->id,
        'class_id' => $class7->id,
        'academic_year_id' => $ayOld->id,
        'attendance_date' => '2026-05-15',
        'status' => StudentAttendance::STATUS_HADIR,
    ]);

    // Promote via Livewire ClassPromotion page
    $this->get(route('attendance.promotion'))->assertSuccessful()->assertSee('Kenaikan Kelas');

    Livewire::test(ClassPromotion::class)
        ->set('sourceClassId', $class7->id)
        ->set('actionType', 'promote')
        ->set('targetClassId', $class8->id)
        ->set('fromAcademicYearId', $ayOld->id)
        ->set('toAcademicYearId', $ayNew->id)
        ->set('selectedStudents', [$student->id])
        ->call('processPromotion');

    // Student is now in VIII A
    $student->refresh();
    expect($student->class_id)->toBe($class8->id);
    expect($student->status)->toBe('active');

    // Class history recorded both VII A (promoted) and VIII A (active)
    expect(StudentClassHistory::where('student_id', $student->id)->where('class_id', $class7->id)->where('status', 'promoted')->exists())->toBeTrue();
    expect(StudentClassHistory::where('student_id', $student->id)->where('class_id', $class8->id)->where('status', 'active')->exists())->toBeTrue();

    // Old attendance row is UNTOUCHED (still VII A)
    expect($oldAtt->fresh()->class_id)->toBe($class7->id);

    // Historical report for VII A in May 2026 STILL includes the promoted student!
    $report = app(AttendanceAnalyticsService::class)->buildPeriodReport(
        $class7->id,
        '2026-05-01',
        '2026-05-31',
        null,
        $ayOld->id
    );
    expect($report['rows'])->toHaveCount(1);
    expect($report['rows'][0]['student_id'])->toBe($student->id);
    expect($report['rows'][0]['hadir'])->toBe(1);

    // Student Detail page renders class history cleanly
    $this->get(route('attendance.students.show', $student))
        ->assertSuccessful()
        ->assertSee('Riwayat Kelas');

    // Graduate the student from VIII A
    Livewire::test(ClassPromotion::class)
        ->set('sourceClassId', $class8->id)
        ->set('actionType', 'graduate')
        ->set('selectedStudents', [$student->id])
        ->call('processPromotion');

    expect($student->fresh()->status)->toBe('graduated');
});
