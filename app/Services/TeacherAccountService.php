<?php

namespace App\Services;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherAccountService
{
    public const FALLBACK_PASSWORD = 'guru12345';

    public function defaultPasswordFor(Teacher $teacher): string
    {
        $nip = trim((string) $teacher->nip);

        return $nip !== '' ? $nip : self::FALLBACK_PASSWORD;
    }

    public function syncUserForTeacher(Teacher $teacher, ?string $customPassword = null): ?User
    {
        $email = trim((string) $teacher->email);
        if ($email === '') {
            return null;
        }

        $displayName = trim("{$teacher->first_name} {$teacher->last_name}");
        if (! empty($teacher->title)) {
            $displayName .= ', ' . trim((string) $teacher->title);
        }

        $user = null;
        if ($teacher->user_id) {
            $user = User::find($teacher->user_id);
        }
        if (! $user) {
            $user = User::where('email', $email)->first();
        }

        if ($user) {
            $updates = [
                'name' => $displayName,
                'email' => $email,
            ];

            if ($user->role !== 'admin') {
                $updates['role'] = 'teacher';
            }

            if ($customPassword !== null && $customPassword !== '') {
                $updates['password'] = Hash::make($customPassword);
            }

            $user->fill($updates)->save();
        } else {
            $passwordToUse = ($customPassword !== null && $customPassword !== '')
                ? $customPassword
                : $this->defaultPasswordFor($teacher);

            $user = User::create([
                'username' => $this->generateUniqueUsername($teacher),
                'name' => $displayName,
                'email' => $email,
                'password' => Hash::make($passwordToUse),
                'role' => 'teacher',
                'email_verified_at' => now(),
            ]);
        }

        if ((int) $teacher->user_id !== (int) $user->id) {
            $teacher->user_id = $user->id;
            $teacher->saveQuietly();
        }

        return $user;
    }

    /**
     * Allow a Teacher (from `teachers` table) to log in directly using Email or NIP
     * without manually creating an account in `users` first.
     */
    public function authenticateTeacherWithoutAccount(string $identifier, string $plainPassword): ?User
    {
        $identifier = trim($identifier);
        if ($identifier === '' || $plainPassword === '') {
            return null;
        }

        $teacher = Teacher::query()
            ->where('status', 'active')
            ->where(function ($q) use ($identifier) {
                $q->where('email', $identifier)
                    ->orWhere('nip', $identifier);
            })
            ->first();

        if (! $teacher) {
            return null;
        }

        // Check if linked/matching user already exists
        $existingUser = $teacher->user_id
            ? User::find($teacher->user_id)
            : User::where('email', $teacher->email)->first();

        if ($existingUser) {
            if ((int) $teacher->user_id !== (int) $existingUser->id) {
                $teacher->user_id = $existingUser->id;
                $teacher->saveQuietly();
            }

            return Hash::check($plainPassword, $existingUser->password) ? $existingUser : null;
        }

        // No user account yet -> verify against default password (NIP or fallback)
        if ($plainPassword !== $this->defaultPasswordFor($teacher)) {
            return null;
        }

        return $this->syncUserForTeacher($teacher, $plainPassword);
    }

    public function syncAllTeachers(): int
    {
        $count = 0;
        foreach (Teacher::all() as $teacher) {
            if ($this->syncUserForTeacher($teacher)) {
                $count++;
            }
        }

        return $count;
    }

    protected function generateUniqueUsername(Teacher $teacher): string
    {
        $nip = trim((string) $teacher->nip);
        if ($nip !== '' && ! User::where('username', $nip)->exists()) {
            return $nip;
        }

        $base = Str::slug(trim("{$teacher->first_name} {$teacher->last_name}"), '_');
        if ($base === '') {
            $base = Str::before((string) $teacher->email, '@') ?: 'guru';
        }

        $candidate = $base;
        $suffix = 1;
        while (User::where('username', $candidate)->exists()) {
            $candidate = "{$base}_{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
