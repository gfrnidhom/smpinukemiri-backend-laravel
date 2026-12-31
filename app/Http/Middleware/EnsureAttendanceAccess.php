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
        $loginRoute = $request->is('scanner', 'scanner/*')
            ? 'attendance.pwa.login'
            : 'attendance.login';

        if (! Auth::check()) {
            return redirect()->route($loginRoute);
        }

        if (! Gate::allows('access-attendance-portal')) {
            if (Auth::user()->isTeacher() || Auth::user()->isHomeroom()) {
                Auth::logout();

                return redirect()->route($loginRoute);
            }

            abort(403, 'Anda tidak memiliki akses ke Portal Absensi Siswa.');
        }

        return $next($request);
    }
}
