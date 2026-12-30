<?php

use App\Livewire\Attendance\ScanQr;
use App\Livewire\Attendance\StudentIdCards;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->teacher = User::factory()->create([
        'username' => 'guru_qr',
        'role' => 'teacher',
    ]);

    $this->class = Classes::create([
        'name' => 'IX A',
        'description' => 'Kelas 9 A',
    ]);

    $this->student = Student::create([
        'first_name' => 'Bagas',
        'last_name' => 'Pratama',
        'nis' => '20260099',
        'class_id' => $this->class->id,
        'status' => 'active',
    ]);
});

it('auto-generates unique qr_token for students and renders QR ID Cards page', function () {
    expect($this->student->qr_token)->not->toBeEmpty();
    expect($this->student->qr_token)->toStartWith('SMPNU-20260099-');

    $wali = User::factory()->create(['username' => 'wali_qr_card', 'role' => User::ROLE_HOMEROOM]);
    $this->actingAs($wali);

    $this->get(route('attendance.id-cards'))
        ->assertSuccessful()
        ->assertSee('Bagas Pratama')
        ->assertSee($this->student->qr_token)
        ->assertSee('data:image/svg+xml;base64,', false);

    Livewire::test(StudentIdCards::class)
        ->call('regenerateToken', $this->student->id);

    $oldToken = $this->student->qr_token;
    $this->student->refresh();
    expect($this->student->qr_token)->not->toBe($oldToken);
});

it('records check-in and check-out attendance via QR code scan', function () {
    $this->actingAs($this->teacher);

    $this->get(route('attendance.scan'))->assertSuccessful()->assertSee('Scan QR Absensi');

    // Check-in via QR token
    Livewire::test(ScanQr::class)
        ->set('scanMode', 'check_in')
        ->set('lateThreshold', '23:59')
        ->call('processScan', $this->student->qr_token)
        ->assertSet('lastResult.type', 'success')
        ->assertSet('lastResult.student_name', 'Bagas Pratama');

    $record = StudentAttendance::where('student_id', $this->student->id)->first();
    expect($record)->not->toBeNull();
    expect($record->status)->toBe(StudentAttendance::STATUS_HADIR);
    expect($record->check_in_time)->not->toBeNull();

    // Check-out via QR token
    Livewire::test(ScanQr::class)
        ->set('scanMode', 'check_out')
        ->call('processScan', $this->student->qr_token)
        ->assertSet('lastResult.type', 'success')
        ->assertSet('lastResult.status_label', 'Pulang');

    $record->refresh();
    expect($record->check_out_time)->not->toBeNull();

    // Unknown QR code returns error
    Livewire::test(ScanQr::class)
        ->call('processScan', 'INVALID-QR-999')
        ->assertSet('lastResult.type', 'error');
});
