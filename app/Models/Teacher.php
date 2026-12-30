<?php

namespace App\Models;

use App\Services\TeacherAccountService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'title',
        'nip',
        'email',
        'phone',
        'address',
        'birthplace',
        'date_of_birth',
        'gender',
        'religion',
        'qualification',
        'specialization',
        'hire_date',
        'employment_status',
        'status',
        'image',
    ];

    protected static function booted(): void
    {
        static::saved(function (Teacher $teacher): void {
            if ($teacher->status === 'active' && ! empty($teacher->email)) {
                app(TeacherAccountService::class)->syncUserForTeacher($teacher);
            }
        });
    }

    public function getFullNameAttribute(): string
    {
        $name = trim("{$this->first_name} {$this->last_name}");

        return $this->title ? "{$name}, {$this->title}" : $name;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
