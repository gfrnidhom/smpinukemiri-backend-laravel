<?php

use App\Actions\Attendance\FinalizeDailyAlphaAction;
use App\Actions\Attendance\RecordQrAttendanceAction;
use App\Jobs\SendAttendanceAlertJob;
use App\Livewire\Attendance\ClassPromotion;
use App\Livewire\Attendance\Report;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Outerweb\Settings\Models\Setting;

uses(RefreshDatabase::class);

it('prevents Kelas 7 -> 8 -> 9 double-jump on Select All and supports Undo rollback', function () {
    $admin = User::factory()->create(['username' => 'admin_test', 'role' => 'admin']);
    $this->actingAs($admin);

    $yearOld = AcademicYear::create([
        'name' => '2025/2026',
        'semester' => 'Genap',
        'start_date' => '2026-01-01',
        'end_date' => '2026-06-30',
        'is_active' => false,
    ]);

    $yearNew = AcademicYear::create([
        'name' => '2026/2027',
        'semester' => 'Ganjil',
        'start_date' => '2026-07-01',
        'end_date' => '2026-12-31',
        'is_active' => true,
    ]);

    $class7 = Classes::create(['name' => 'VII A']);
    $class8 = Classes::create(['name' => 'VIII A']);
    $class9 = Classes::create(['name' => 'IX A']);

    $student7 = Student::create([
        'first_name' => 'Budi',
        'last_name' => 'Kelas7',
        'nis' => '20260701',
        'class_id' => $class7->id,
        'status' => 'active',
    ]);

    $student8 = Student::create([
        'first_name' => 'Siti',
        'last_name' => 'Kelas8',
        'nis' => '20260801',
        'class_id' => $class8->id,
        'status' => 'active',
    ]);

    // Step 1: Trying to move Kelas 7 -> Kelas 8 while Kelas 8 still has students is blocked without confirmation
    Livewire::test(ClassPromotion::class)
        ->set('fromAcademicYearId', $yearOld->id)
        ->set('toAcademicYearId', $yearNew->id)
        ->set('sourceClassId', $class7->id)
        ->set('targetClassId', $class8->id)
        ->set('actionType', 'promote')
        ->call('processPromotion')
        ->assertHasErrors('targetClassId');

    expect($student7->fresh()->class_id)->toBe($class7->id);

    // Step 2: Confirm merge and promote Kelas 7 -> Kelas 8
    Livewire::test(ClassPromotion::class)
        ->set('fromAcademicYearId', $yearOld->id)
        ->set('toAcademicYearId', $yearNew->id)
        ->set('sourceClassId', $class7->id)
        ->set('targetClassId', $class8->id)
        ->set('actionType', 'promote')
        ->set('confirmTargetOccupied', true)
        ->call('processPromotion')
        ->assertHasNoErrors();

    expect($student7->fresh()->class_id)->toBe($class8->id);

    // Step 3: Now open Kelas 8 (contains BOTH Budi from 7 and Siti from 8) and Select All -> Promote to Kelas 9
    $component = Livewire::test(ClassPromotion::class)
        ->set('fromAcademicYearId', $yearOld->id)
        ->set('toAcademicYearId', $yearNew->id)
        ->set('sourceClassId', $class8->id)
        ->set('targetClassId', $class9->id)
        ->set('actionType', 'promote')
        ->call('selectAllInSourceClass');

    // ONLY student8 should be selected; student7 is automatically locked!
    expect($component->get('selectedStudents'))->toBe([$student8->id]);

    $component->call('processPromotion')->assertHasNoErrors();

    expect($student8->fresh()->class_id)->toBe($class9->id);
    expect($student7->fresh()->class_id)->toBe($class8->id); // Safe! Did NOT jump to Kelas 9

    // Step 4: Undo last batch restores student8 back to Kelas 8 cleanly
    $component->call('rollbackLastBatch')->assertHasNoErrors();

    expect($student8->fresh()->class_id)->toBe($class8->id);
    expect($student7->fresh()->class_id)->toBe($class8->id);
});

it('skips School Holidays during Auto-Alpa and marks only unrecorded students on normal school days', function () {
    Queue::fake();

    $class = Classes::create(['name' => 'VII B']);
    $presentStudent = Student::create([
        'first_name' => 'Ahmad',
        'last_name' => 'Hadir',
        'nis' => '20260011',
        'class_id' => $class->id,
        'status' => 'active',
    ]);
    $absentStudent = Student::create([
        'first_name' => 'Rudi',
        'last_name' => 'Bolos',
        'nis' => '20260012',
        'class_id' => $class->id,
        'status' => 'active',
    ]);

    SchoolHoliday::create([
        'date' => '2026-08-17',
        'name' => 'Hari Kemerdekaan RI',
        'type' => 'national',
    ]);

    // Holiday date -> skipped
    $holidayRes = app(FinalizeDailyAlphaAction::class)->execute('2026-08-17', $class->id);
    expect($holidayRes['skipped_holiday'])->toBeTrue();
    expect($holidayRes['marked'])->toBe(0);

    // Normal weekday (Tuesday 2026-08-18): Ahmad already scanned, Rudi did not
    StudentAttendance::create([
        'student_id' => $presentStudent->id,
        'class_id' => $class->id,
        'attendance_date' => '2026-08-18',
        'status' => StudentAttendance::STATUS_HADIR,
        'check_in_time' => '06:55:00',
    ]);

    $normalRes = app(FinalizeDailyAlphaAction::class)->execute('2026-08-18', $class->id);
    expect($normalRes['skipped_holiday'])->toBeFalse();
    expect($normalRes['marked'])->toBe(1);

    expect(
        StudentAttendance::query()
            ->where('student_id', $absentStudent->id)
            ->whereDate('attendance_date', '2026-08-18')
            ->where('status', StudentAttendance::STATUS_ALPHA)
            ->exists()
    )->toBeTrue();

    Queue::assertPushed(SendAttendanceAlertJob::class, 1);
});

it('resolves dynamic late threshold from Settings and sends WhatsApp alerts when enabled', function () {
    Http::fake();

    Setting::set('attendance_check_in_time', '07:30');
    Setting::set('attendance_late_tolerance_minutes', '10');
    Setting::set('attendance_wa_enabled', '1');
    Setting::set('attendance_wa_endpoint', 'https://wa.example.test/send');
    Setting::set('attendance_wa_token', 'tok-secret-999');
    Setting::set('attendance_wa_template', 'Halo Ortu {nama} ({kelas}): {status} pada {tanggal} {jam}');

    expect(RecordQrAttendanceAction::resolveLateThreshold())->toBe('07:40');

    $class = Classes::create(['name' => 'VIII B']);
    $student = Student::create([
        'first_name' => 'Dina',
        'last_name' => 'Putri',
        'nis' => '20260099',
        'phone' => '081234567890',
        'class_id' => $class->id,
        'status' => 'active',
    ]);

    $attendance = StudentAttendance::create([
        'student_id' => $student->id,
        'class_id' => $class->id,
        'attendance_date' => '2026-08-18',
        'status' => StudentAttendance::STATUS_TERLAMBAT,
        'check_in_time' => '07:45:00',
    ]);

    (new SendAttendanceAlertJob($attendance->id))->handle();

    Http::assertSent(function ($request) {
        return $request->url() === 'https://wa.example.test/send'
            && $request->hasHeader('Authorization', 'tok-secret-999')
            && $request['target'] === '081234567890'
            && str_contains($request['message'], 'Dina Putri')
            && str_contains($request['message'], 'TERLAMBAT');
    });
});

it('renders school-holidays CRUD, attendance settings page, and exports Excel report', function () {
    $admin = User::factory()->create(['username' => 'admin_test', 'role' => 'admin']);
    $this->actingAs($admin);

    $this->get(route('admin.resource', ['resource' => 'school-holidays']))->assertOk();
    $this->get(route('admin.settings', ['section' => 'attendance']))->assertOk();

    Livewire::test(Report::class)
        ->call('exportExcel')
        ->assertFileDownloaded();
});
