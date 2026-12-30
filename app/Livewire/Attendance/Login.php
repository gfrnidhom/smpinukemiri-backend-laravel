<?php

namespace App\Livewire\Attendance;

use App\Services\TeacherAccountService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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
        if (Auth::check() && Auth::user()->canAccessAdminPortal()) {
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
        $throttleKey = 'attendance-login:' . Str::lower($identifier) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'identifier' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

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
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'identifier' => 'Email/NIP atau password tidak cocok.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $user = Auth::user();
        if (! $user->canAccessAdminPortal()) {
            Auth::logout();
            throw ValidationException::withMessages([
                'identifier' => 'Akun Anda tidak memiliki akses ke Portal Absensi atau status guru tidak aktif.',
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
