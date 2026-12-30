<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAttendanceAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('attendance.login');
        }

        $user = Auth::user();

        if (! in_array($user->role, ['admin', 'teacher'], true)) {
            abort(403, 'Anda tidak memiliki akses ke Portal Absensi Siswa.');
        }

        if ($user->role === 'teacher' && $user->teacher && $user->teacher->status !== 'active') {
            Auth::logout();

            return redirect()->route('attendance.login');
        }

        return $next($request);
    }
}
