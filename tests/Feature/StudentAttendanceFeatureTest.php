<?php

use App\Livewire\Admin\ResourceManager;
use App\Livewire\Admin\SettingsManager;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use App\Services\AttendanceAnalyticsService;
use App\Support\AdminResourceRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create([
        'username' => 'admin_test',
        'role' => 'admin',
    ]);

    $this->class = Classes::create([
        'name' => 'VII A',
        'description' => 'Kelas 7 A',
    ]);

    $this->student = Student::create([
        'first_name' => 'Ahmad',
        'last_name' => 'Fauzi',
        'nis' => '20260001',
        'email' => 'ahmad@example.com',
        'phone' => '08123456789',
        'gender' => 'male',
        'class_id' => $this->class->id,
        'status' => 'active',
    ]);
});

it('builds accurate student heatmap grid, stats, and streaks', function () {
    StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => '2026-12-01',
        'status' => StudentAttendance::STATUS_HADIR,
        'check_in_time' => '06:55:00',
        'recorded_by' => $this->admin->id,
    ]);
    StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => '2026-12-02',
        'status' => StudentAttendance::STATUS_TERLAMBAT,
        'check_in_time' => '07:20:00',
        'note' => 'Hujan deras',
        'recorded_by' => $this->admin->id,
    ]);
    StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => '2026-12-03',
        'status' => StudentAttendance::STATUS_ALPHA,
        'recorded_by' => $this->admin->id,
    ]);
    StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => '2026-12-04',
        'status' => StudentAttendance::STATUS_HADIR,
        'check_in_time' => '06:50:00',
        'recorded_by' => $this->admin->id,
    ]);

    $service = app(AttendanceAnalyticsService::class);
    $heatmap = $service->buildStudentHeatmap($this->student->id, 2026, 'year');

    expect($heatmap['weeks'])->not->toBeEmpty();
    expect($heatmap['weeks'][0])->toHaveCount(7);
    expect($heatmap['stats'])->toMatchArray([
        'total' => 4,
        'hadir' => 2,
        'terlambat' => 1,
        'izin' => 0,
        'sakit' => 0,
        'alpha' => 1,
        'present_total' => 3,
        'percentage' => 75.0,
        'current_streak' => 1,
        'longest_streak' => 2,
    ]);
    expect($heatmap['recordsByDate'])->toHaveKey('2026-12-02');
    expect($heatmap['recordsByDate']['2026-12-02']['status'])->toBe('terlambat');
});

it('builds accurate period report and daily matrix', function () {
    StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => '2026-12-10',
        'status' => StudentAttendance::STATUS_HADIR,
        'check_in_time' => '06:55:00',
    ]);
    StudentAttendance::create([
        'student_id' => $this->student->id,
        'class_id' => $this->class->id,
        'attendance_date' => '2026-12-11',
        'status' => StudentAttendance::STATUS_SAKIT,
        'note' => 'Demam',
    ]);

    $service = app(AttendanceAnalyticsService::class);
    $report = $service->buildPeriodReport($this->class->id, '2026-12-01', '2026-12-31');

    expect($report['dates'])->toHaveCount(31);
    expect($report['rows'])->toHaveCount(1);
    expect($report['rows'][0])->toMatchArray([
        'student_id' => $this->student->id,
        'hadir' => 1,
        'sakit' => 1,
        'total' => 2,
        'percentage' => 50.0,
    ]);
    expect($report['rows'][0]['daily']['2026-12-10']['short'])->toBe('H');
    expect($report['rows'][0]['daily']['2026-12-11']['short'])->toBe('S');
    expect($report['summary']['average_percentage'])->toBe(50.0);
});

it('renders all migrated Livewire /admin resources, CRUD, and settings pages without Filament', function () {
    $this->actingAs($this->admin);

    $this->get('/admin')->assertSuccessful();

    foreach (array_keys(AdminResourceRegistry::all()) as $slug) {
        $this->get(route('admin.resource', ['resource' => $slug]))->assertSuccessful();
    }

    // Create a class via Livewire ResourceManager
    Livewire::test(ResourceManager::class, ['resource' => 'classes'])
        ->call('openCreate')
        ->set('form.name', 'IX Unggulan')
        ->set('form.description', 'Kelas unggulan')
        ->call('save')
        ->assertSet('showModal', false);

    expect(Classes::where('name', 'IX Unggulan')->exists())->toBeTrue();

    // Settings pages (general, about, contact)
    foreach (['general', 'about', 'contact'] as $section) {
        $this->get(route('admin.settings', ['section' => $section]))->assertSuccessful();
    }

    Livewire::test(SettingsManager::class, ['section' => 'general'])
        ->set('values.site_name', 'SMP Islam Nurul Ulum Kemiri')
        ->call('save')
        ->assertSet('flashMessage', 'Pengaturan berhasil disimpan.');
});
