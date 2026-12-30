<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_HOMEROOM = 'wali_kelas';
    public const ROLE_USER = 'users';

    public static function roleOptions(): array
    {
        return [
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_TEACHER => 'Guru',
            self::ROLE_HOMEROOM => 'Wali Kelas',
            self::ROLE_USER => 'Users',
        ];
    }

    public static function staffRoles(): array
    {
        return [
            self::ROLE_ADMIN,
            self::ROLE_TEACHER,
            self::ROLE_HOMEROOM,
        ];
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'role',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function isHomeroom(): bool
    {
        return $this->role === self::ROLE_HOMEROOM;
    }

    public function isStaff(): bool
    {
        return in_array($this->role, self::staffRoles(), true);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::roleOptions()[$this->role] ?? ucfirst((string) $this->role);
    }

    public function canAccessAdminPortal(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isTeacher() || $this->isHomeroom()) {
            $teacher = $this->teacher;

            return $teacher === null || $teacher->status === 'active';
        }

        return false;
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function registration_students()
    {
        return $this->belongsTo(RegistrationStudent::class);
    }
}
