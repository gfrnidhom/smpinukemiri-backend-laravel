<?php

use App\Livewire\Attendance\DailyInput;
use App\Livewire\Attendance\Login as AttendanceLogin;
use App\Livewire\Attendance\Report;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->class = Classes::create([
        'name' => 'VIII A',
        'description' => 'Kelas 8 A',
    ]);

    $this->student = Student::create([
        'first_name' => 'Dewi',
        'last_name' => 'Lestari',
        'nis' => '20260010',
        'email' => 'dewi@example.com',
        'phone' => '081234560010',
        'gender' => 'female',
        'class_id' => $this->class->id,
        'status' => 'active',
    ]);
});

it('redirects guests to /absensi/login and allows teacher auto-login via Livewire without a pre-existing User account', function () {
    $this->get('/absensi')->assertRedirect('/absensi/login');

    DB::table('teachers')->insert([
        'first_name' => 'Budi',
        'last_name' => 'Santoso',
        'title' => 'S.Pd.',
        'nip' => '198703152021011001',
        'email' => 'budi.guru@example.com',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(User::where('email', 'budi.guru@example.com')->exists())->toBeFalse();

    Livewire::test(AttendanceLogin::class)
        ->set('identifier', '198703152021011001')
        ->set('password', '198703152021011001')
        ->call('authenticate')
        ->assertRedirect(route('attendance.dashboard'));

    $this->assertAuthenticated();
    expect(User::where('email', 'budi.guru@example.com')->value('role'))->toBe('teacher');
});

it('renders all Livewire + Tailwind shadcn attendance pages, saves daily attendance, and exports PDF', function () {
    $teacherUser = User::factory()->create([
        'username' => 'guru_livewire',
        'role' => 'teacher',
    ]);

    $this->actingAs($teacherUser);

    // Input daily attendance via Livewire
    Livewire::test(DailyInput::class)
        ->set('attendanceDate', now()->toDateString())
        ->set('selectedClassId', $this->class->id)
        ->call('setRowStatus', $this->student->id, StudentAttendance::STATUS_TERLAMBAT)
        ->set("rows.{$this->student->id}.note", 'Ban bocor')
        ->call('saveAttendance')
        ->assertSet('flashMessage', fn ($val) => str_contains((string) $val, 'Berhasil menyimpan 1 data absensi'));

    expect(StudentAttendance::where('student_id', $this->student->id)->where('status', 'terlambat')->exists())->toBeTrue();

    // Render all standalone Livewire pages (non-Filament)
    $this->get(route('attendance.dashboard'))->assertSuccessful()->assertSee('Target Kehadiran');
    $this->get(route('attendance.input'))->assertSuccessful()->assertSee('Input Absensi Harian');
    $this->get(route('attendance.check', ['student' => $this->student->id]))->assertSuccessful()->assertSee('Indikator Absensi Per Tanggal');
    $this->get(route('attendance.students'))->assertSuccessful()->assertSee('Dewi Lestari');
    $this->get(route('attendance.students.show', $this->student))->assertSuccessful()->assertSee('Dewi Lestari');

    // Reports & CSV export require Wali Kelas or Admin
    $wali = User::factory()->create(['username' => 'wali_portal_rpt', 'role' => User::ROLE_HOMEROOM]);
    $this->actingAs($wali);
    $this->get(route('attendance.report'))->assertSuccessful()->assertSee('Laporan & Rekapitulasi Absensi');

    // CSV download via Livewire
    Livewire::test(Report::class)
        ->call('exportCsv')
        ->assertFileDownloaded();

    // PDF endpoints
    $this->get(route('attendance.report-pdf', [
        'class_id' => $this->class->id,
        'start_date' => now()->startOfMonth()->toDateString(),
        'end_date' => now()->endOfMonth()->toDateString(),
    ]))->assertSuccessful()->assertHeader('content-type', 'application/pdf');

    $this->get(route('attendance.student-pdf', [
        'student' => $this->student->id,
        'year' => now()->year,
    ]))->assertSuccessful()->assertHeader('content-type', 'application/pdf');
});
