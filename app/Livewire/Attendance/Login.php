<?php

namespace App\Livewire\Attendance;

use App\Services\TeacherAccountService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.attendance-guest')]
#[Title('Login Portal Absensi')]
class Login extends Component
{
    public string $identifier = '';
    public string $password = '';
    public bool $remember = false;

    public function mount(): void
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'teacher'], true)) {
            $this->redirectRoute('attendance.dashboard', navigate: true);
        }
    }

    public function authenticate(): void
    {
        $this->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identifier.required' => 'Email atau NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim($this->identifier);
        $loggedIn = false;

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $loggedIn = Auth::attempt([
                'email' => $identifier,
                'password' => $this->password,
            ], $this->remember);
        } else {
            $loggedIn = Auth::attempt([
                'username' => $identifier,
                'password' => $this->password,
            ], $this->remember);
        }

        if (! $loggedIn) {
            $teacherUser = app(TeacherAccountService::class)
                ->authenticateTeacherWithoutAccount($identifier, $this->password);

            if ($teacherUser) {
                Auth::login($teacherUser, $this->remember);
                $loggedIn = true;
            }
        }

        if (! $loggedIn) {
            throw ValidationException::withMessages([
                'identifier' => 'Email/NIP atau password tidak cocok.',
            ]);
        }

        $user = Auth::user();
        if (! in_array($user->role, ['admin', 'teacher'], true)) {
            Auth::logout();
            throw ValidationException::withMessages([
                'identifier' => 'Akun Anda tidak memiliki akses ke Portal Absensi.',
            ]);
        }

        if ($user->role === 'teacher' && $user->teacher && $user->teacher->status !== 'active') {
            Auth::logout();
            throw ValidationException::withMessages([
                'identifier' => 'Status guru tidak aktif.',
            ]);
        }

        session()->regenerate();

        $this->redirectRoute('attendance.dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.attendance.login');
    }
}
