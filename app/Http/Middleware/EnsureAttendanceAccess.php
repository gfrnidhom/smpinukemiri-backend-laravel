<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EnsureAttendanceAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('attendance.login');
        }

        if (! Gate::allows('access-attendance-portal')) {
            if (Auth::user()->isTeacher() || Auth::user()->isHomeroom()) {
                Auth::logout();

                return redirect()->route('attendance.login');
            }

            abort(403, 'Anda tidak memiliki akses ke Portal Absensi Siswa.');
        }

        return $next($request);
    }
}
