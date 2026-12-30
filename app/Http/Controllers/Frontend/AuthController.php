<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TeacherAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    //

    public function login()
    {
        if (Auth::check()) {
            return redirect('/'); // Jika sudah login, alihkan ke dashboard
        }
        $title = 'Masuk Akun | SMP Islam Nurul Ulum Kemiri';
        return view('frontend.auth.login', compact(['title']));
    }

    public function register()
    {
        if (Auth::check()) {
            return redirect('/'); // Jika sudah login, alihkan ke dashboard
        }
        $title = 'Registrasi Akun PPDB | SMP Islam Nurul Ulum Kemiri';
        return view('frontend.auth.register', compact(['title']));
    }

    function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ]);

        $identifier = trim((string) $request->input('email'));
        $password = (string) $request->input('password');

        $loggedIn = false;

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $loggedIn = Auth::attempt(['email' => $identifier, 'password' => $password]);
        } else {
            $loggedIn = Auth::attempt(['username' => $identifier, 'password' => $password]);
        }

        if (! $loggedIn) {
            $teacherUser = app(TeacherAccountService::class)
                ->authenticateTeacherWithoutAccount($identifier, $password);

            if ($teacherUser) {
                Auth::login($teacherUser);
                $loggedIn = true;
            }
        }

        if ($loggedIn) {
            $request->session()->regenerate();
            Alert::success('Selamat Datang!', 'Login berhasil.');

            if (Auth::user()->isTeacher() || Auth::user()->isHomeroom()) {
                return redirect()->route('attendance.dashboard');
            }
            if (Auth::user()->isAdmin()) {
                return redirect('/admin/');
            }
            return redirect('/');
        }

        Alert::error('Gagal!', 'Email/NIP atau password salah.');
        return back();
    }

    function postRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'users',
            'email_verified_at' => now(),
        ]);

        Alert::success('Berhasil!', 'Registrasi berhasil, silakan login.');

        return redirect()->route('login');
    }

    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
