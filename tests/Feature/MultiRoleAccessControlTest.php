<?php

use App\Livewire\Attendance\DailyInput;
use App\Livewire\Attendance\ScanQr;
use App\Livewire\Attendance\StudentDetail;
use App\Models\Classes;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->class = Classes::create(['name' => 'VII A']);
    $this->student = Student::create([
        'first_name' => 'Ahmad',
        'last_name' => 'Rbac',
        'nis' => '20269901',
        'class_id' => $this->class->id,
        'status' => 'active',
    ]);
});

it('blocks regular users (PPDB) from all /absensi and /admin routes with 403', function () {
    $user = User::factory()->create(['username' => 'ppdb_user', 'role' => User::ROLE_USER]);
    $this->actingAs($user);

    $this->get(route('attendance.dashboard'))->assertForbidden();
    $this->get(route('attendance.pwa'))->assertForbidden();
    $this->get(route('attendance.scan'))->assertForbidden();
    $this->get(route('attendance.input'))->assertForbidden();
    $this->get(route('attendance.report'))->assertForbidden();
    $this->get(route('attendance.id-cards'))->assertForbidden();
    $this->get(route('attendance.promotion'))->assertForbidden();
    $this->get(route('admin.resource', ['resource' => 'students']))->assertForbidden();
    $this->get(route('admin.settings', ['section' => 'attendance']))->assertForbidden();
});

it('restricts teacher (Guru) to operational attendance pages and blocks reports, ID cards, promotion, auto-alpha, and admin', function () {
    $teacher = User::factory()->create(['username' => 'guru_rbac', 'role' => User::ROLE_TEACHER]);
    $this->actingAs($teacher);

    // Allowed operational pages
    $this->get(route('attendance.dashboard'))->assertOk();
    $this->get(route('attendance.pwa'))->assertOk()->assertSee('Scanner Absensi');
    $this->get(route('attendance.scan'))->assertOk();
    $this->get(route('attendance.input'))->assertOk();
    $this->get(route('attendance.check'))->assertOk();
    $this->get(route('attendance.students'))->assertOk();
    $this->get(route('attendance.students.show', $this->student))->assertOk();

    // Forbidden pages
    $this->get(route('attendance.report'))->assertForbidden();
    $this->get(route('attendance.report-pdf'))->assertForbidden();
    $this->get(route('attendance.id-cards'))->assertForbidden();
    $this->get(route('attendance.promotion'))->assertForbidden();
    $this->get(route('admin.resource', ['resource' => 'students']))->assertForbidden();
    $this->get(route('admin.settings', ['section' => 'attendance']))->assertForbidden();

    // Allowed Livewire actions for Guru (including Auto-Alpa)
    Livewire::test(ScanQr::class)->call('finalizeTodayAlpha')->assertHasNoErrors();
    Livewire::test(DailyInput::class)->call('finalizeUnrecordedAlpha')->assertHasNoErrors();

    // Forbidden Livewire actions for Guru
    Livewire::test(StudentDetail::class, ['student' => $this->student])->call('regenerateQr')->assertForbidden();
});

it('allows wali_kelas reports, ID cards, and auto-alpha, but blocks class promotion and admin settings/resources', function () {
    $wali = User::factory()->create(['username' => 'wali_rbac', 'role' => User::ROLE_HOMEROOM]);
    $this->actingAs($wali);

    // Allowed for Wali Kelas
    $this->get(route('attendance.dashboard'))->assertOk();
    $this->get(route('attendance.pwa'))->assertOk()->assertSee('Scanner Absensi');
    $this->get(route('attendance.scan'))->assertOk();
    $this->get(route('attendance.input'))->assertOk();
    $this->get(route('attendance.report'))->assertOk();
    $this->get(route('attendance.id-cards'))->assertOk();

    // Forbidden for Wali Kelas (Admin only)
    $this->get(route('attendance.promotion'))->assertForbidden();
    $this->get(route('admin.resource', ['resource' => 'students']))->assertForbidden();
    $this->get(route('admin.settings', ['section' => 'attendance']))->assertForbidden();
});

it('grants full access to admin across all attendance, promotion, resource, and settings routes', function () {
    $admin = User::factory()->create(['username' => 'admin_rbac', 'role' => User::ROLE_ADMIN]);
    $this->actingAs($admin);

    $this->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard Website');
    $this->get(route('attendance.dashboard'))->assertOk()->assertSee('Ringkasan Absensi');
    $this->get(route('attendance.report'))->assertOk();
    $this->get(route('attendance.id-cards'))->assertOk();
    $this->get(route('attendance.promotion'))->assertOk();
    $this->get(route('admin.resource', ['resource' => 'students']))->assertOk();
    $this->get(route('admin.settings', ['section' => 'attendance']))->assertOk();
});

it('redirects guests from /scanner to /scanner/login and allows teacher login straight to /scanner', function () {
    $this->get(route('attendance.pwa'))->assertRedirect(route('attendance.pwa.login'));
    $this->get(route('attendance.pwa.login'))->assertOk()->assertSee('Scanner Absensi QR');

    $teacher = User::factory()->create([
        'username' => '198801012015011001',
        'email' => 'guru.pwa@sekolah.sch.id',
        'password' => bcrypt('rahasia123'),
        'role' => User::ROLE_TEACHER,
    ]);

    Livewire::test(\App\Livewire\Attendance\PwaLogin::class)
        ->set('login', '198801012015011001')
        ->set('password', 'rahasia123')
        ->call('authenticate')
        ->assertRedirect(route('attendance.pwa'));

    expect(auth()->id())->toBe($teacher->id);
});
