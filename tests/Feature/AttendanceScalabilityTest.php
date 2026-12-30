<?php

use App\Actions\Attendance\RecordQrAttendanceAction;
use App\Jobs\SendAttendanceAlertJob;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->class = Classes::create(['name' => 'VII B', 'description' => 'Kelas 7 B']);
    $this->student = Student::create([
        'first_name' => 'Fajar',
        'last_name' => 'Nugroho',
        'nis' => '20260777',
        'class_id' => $this->class->id,
        'status' => 'active',
    ]);
});

it('automatically invalidates attendance cache version on save and delete', function () {
    $v1 = StudentAttendance::cacheVersion();

    $record = StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => now()->toDateString(),
        'status' => StudentAttendance::STATUS_HADIR,
    ]);

    $v2 = StudentAttendance::cacheVersion();
    expect($v2)->toBeGreaterThan($v1);

    $record->delete();
    $v3 = StudentAttendance::cacheVersion();
    expect($v3)->toBeGreaterThan($v2);
});

it('records on-time, late, duplicate, and check-out scans accurately via RecordQrAttendanceAction', function () {
    $action = app(RecordQrAttendanceAction::class);

    // Late check-in at 07:30 with 07:15 threshold
    $lateRes = $action->execute(
        rawCode: $this->student->qr_token,
        scanMode: 'check_in',
        attendanceDate: '2026-12-30',
        lateThreshold: '07:15',
        now: Carbon::create(2026, 12, 30, 7, 30, 0),
    );
    expect($lateRes['type'])->toBe('warning');
    expect($lateRes['status_label'])->toBe('Terlambat');

    // Duplicate check-in warning
    $dupRes = $action->execute(
        rawCode: $this->student->nis,
        scanMode: 'check_in',
        attendanceDate: '2026-12-30',
        lateThreshold: '07:15',
        now: Carbon::create(2026, 12, 30, 7, 35, 0),
    );
    expect($dupRes['type'])->toBe('warning');
    expect($dupRes['title'])->toBe('Sudah Absen Masuk Hari Ini');

    // Check-out at 14:00
    $outRes = $action->execute(
        rawCode: $this->student->qr_token,
        scanMode: 'check_out',
        attendanceDate: '2026-12-30',
        now: Carbon::create(2026, 12, 30, 14, 0, 0),
    );
    expect($outRes['type'])->toBe('success');
    expect($outRes['status_label'])->toBe('Pulang');
});

it('enforces role policies across admin, wali_kelas, teacher, and regular users', function () {
    $admin = User::factory()->create(['username' => 'adm_pol', 'role' => User::ROLE_ADMIN]);
    $homeroom = User::factory()->create(['username' => 'wk_pol', 'role' => User::ROLE_HOMEROOM]);
    $teacher = User::factory()->create(['username' => 'gr_pol', 'role' => User::ROLE_TEACHER]);
    $regular = User::factory()->create(['username' => 'usr_pol', 'role' => User::ROLE_USER]);

    $attendance = StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => now()->toDateString(),
        'status' => StudentAttendance::STATUS_HADIR,
    ]);

    // Gate & Policy matrix
    expect(Gate::forUser($admin)->allows('manage-admin-resources'))->toBeTrue();
    expect(Gate::forUser($admin)->allows('delete', $attendance))->toBeTrue();

    expect(Gate::forUser($homeroom)->allows('access-attendance-portal'))->toBeTrue();
    expect(Gate::forUser($homeroom)->allows('delete', $attendance))->toBeTrue();
    expect(Gate::forUser($homeroom)->allows('manage-admin-resources'))->toBeFalse();

    expect(Gate::forUser($teacher)->allows('access-attendance-portal'))->toBeTrue();
    expect(Gate::forUser($teacher)->allows('scan', StudentAttendance::class))->toBeTrue();
    expect(Gate::forUser($teacher)->allows('delete', $attendance))->toBeFalse();

    expect(Gate::forUser($regular)->allows('access-attendance-portal'))->toBeFalse();

    // HTTP checks
    $this->actingAs($homeroom)->get(route('attendance.dashboard'))->assertSuccessful();
    $this->actingAs($homeroom)->get(route('admin.resource', ['resource' => 'users']))->assertForbidden();
    $this->actingAs($regular)->get(route('attendance.dashboard'))->assertForbidden();
});

it('stamps active academic year and dispatches SendAttendanceAlertJob when late', function () {
    Queue::fake();

    $ay1 = AcademicYear::create([
        'name' => '2025/2026',
        'semester' => 'Genap',
        'start_date' => '2026-01-01',
        'end_date' => '2026-06-30',
        'is_active' => true,
    ]);
    $ay2 = AcademicYear::create([
        'name' => '2026/2027',
        'semester' => 'Ganjil',
        'start_date' => '2026-07-01',
        'end_date' => '2026-12-31',
        'is_active' => true,
    ]);

    expect($ay1->fresh()->is_active)->toBeFalse();
    expect(AcademicYear::active()->id)->toBe($ay2->id);

    $res = app(RecordQrAttendanceAction::class)->execute(
        rawCode: $this->student->qr_token,
        scanMode: 'check_in',
        attendanceDate: '2026-12-30',
        lateThreshold: '07:15',
        now: Carbon::create(2026, 12, 30, 7, 45, 0),
    );

    $attendance = StudentAttendance::find($res['attendance_id']);
    expect($attendance->academic_year_id)->toBe($ay2->id);

    Queue::assertPushed(SendAttendanceAlertJob::class, fn ($job) => $job->attendanceId === $attendance->id);
});
