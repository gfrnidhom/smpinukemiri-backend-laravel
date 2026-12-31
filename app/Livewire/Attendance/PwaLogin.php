<?php

namespace App\Livewire\Attendance;

use App\Services\TeacherAccountService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.pwa-scanner')]
#[Title('Masuk Scanner Absensi')]
class PwaLogin extends Component
{
    public string $login = '';
    public string $password = '';
    public bool $remember = true;

    public function mount(): void
    {
        if (Auth::check() && Auth::user()->canAccessAdminPortal()) {
            $this->redirectRoute('attendance.pwa');
        }
    }

    public function authenticate(): void
    {
        $this->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Masukkan Email atau NIP guru Anda.',
            'password.required' => 'Masukkan kata sandi.',
        ]);

        $identifier = trim($this->login);
        $throttleKey = 'pwa-login:' . Str::lower($identifier) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('login', "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.");

            return;
        }

        $credentials = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? ['email' => $identifier, 'password' => $this->password]
            : ['username' => $identifier, 'password' => $this->password];

        $attempted = Auth::attempt($credentials, $this->remember);

        if (! $attempted) {
            $teacherUser = app(TeacherAccountService::class)
                ->authenticateTeacherWithoutAccount($identifier, $this->password);

            if ($teacherUser) {
                Auth::login($teacherUser, $this->remember);
                $attempted = true;
            }
        }

        if (! $attempted) {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('login', 'Email/NIP atau kata sandi tidak cocok.');

            return;
        }

        if (! Auth::user()->canAccessAdminPortal()) {
            Auth::logout();
            RateLimiter::hit($throttleKey, 60);
            $this->addError('login', 'Akun ini tidak memiliki akses ke Scanner Absensi Guru.');

            return;
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        $this->redirectRoute('attendance.pwa');
    }

    public function render()
    {
        return view('livewire.attendance.pwa-login');
    }
}
