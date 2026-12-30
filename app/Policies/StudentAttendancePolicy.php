<?php

namespace App\Policies;

use App\Models\StudentAttendance;
use App\Models\User;

class StudentAttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdminPortal();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdminPortal();
    }

    public function scan(User $user): bool
    {
        return $user->canAccessAdminPortal();
    }

    public function update(User $user, StudentAttendance $attendance): bool
    {
        return $user->canAccessAdminPortal();
    }

    public function delete(User $user, StudentAttendance $attendance): bool
    {
        return $user->isAdmin() || $user->isHomeroom();
    }

    public function exportReport(User $user): bool
    {
        return $user->isAdmin() || $user->isHomeroom();
    }

    public function manageIdCards(User $user): bool
    {
        return $user->isAdmin() || $user->isHomeroom();
    }
}
