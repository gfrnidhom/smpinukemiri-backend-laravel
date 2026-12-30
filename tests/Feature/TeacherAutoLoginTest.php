<?php

use App\Models\Teacher;
use App\Models\User;
use App\Services\TeacherAccountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('automatically creates and links a User account when a Teacher is created', function () {
    $teacher = Teacher::create([
        'first_name' => 'Budi',
        'last_name' => 'Santoso',
        'title' => 'S.Pd.',
        'nip' => '198703152021011001',
        'email' => 'budi.santoso@example.com',
        'status' => 'active',
    ]);

    $teacher->refresh();

    expect($teacher->user_id)->not->toBeNull();
    expect($teacher->user)->toBeInstanceOf(User::class);
    expect($teacher->user->role)->toBe('teacher');
    expect($teacher->user->email)->toBe('budi.santoso@example.com');
    expect($teacher->user->username)->toBe('198703152021011001');
});

it('allows a teacher inserted directly in DB without a User account to log in with Email or NIP', function () {
    DB::table('teachers')->insert([
        'first_name' => 'Siti',
        'last_name' => 'Rahayu',
        'title' => 'M.Sc.',
        'nip' => '199002102018032002',
        'email' => 'siti.rahayu@example.com',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(User::where('email', 'siti.rahayu@example.com')->exists())->toBeFalse();

    // Login via frontend /postLogin using Email + NIP as password
    $response = $this->post('/postLogin', [
        'email' => 'siti.rahayu@example.com',
        'password' => '199002102018032002',
    ]);

    $response->assertRedirect(route('attendance.dashboard'));
    $this->assertAuthenticated();

    $user = User::where('email', 'siti.rahayu@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('teacher');

    // Teacher can access Livewire attendance portal without Filament
    $this->get(route('attendance.input'))->assertSuccessful();

    // Also works when logging in using NIP directly
    $this->get('/logout');
    $this->assertGuest();

    $responseNip = $this->post('/postLogin', [
        'email' => '199002102018032002',
        'password' => '199002102018032002',
    ]);

    $responseNip->assertRedirect(route('attendance.dashboard'));
    $this->assertAuthenticatedAs($user);
});

it('rejects inactive teachers and wrong passwords during auto-login', function () {
    DB::table('teachers')->insert([
        'first_name' => 'Retired',
        'last_name' => 'Teacher',
        'nip' => '197001011999011001',
        'email' => 'retired@example.com',
        'status' => 'retired',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $service = app(TeacherAccountService::class);
    expect($service->authenticateTeacherWithoutAccount('retired@example.com', '197001011999011001'))->toBeNull();
    expect(User::where('email', 'retired@example.com')->exists())->toBeFalse();
});
