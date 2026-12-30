<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Student extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'nis',
        'qr_token',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        'class_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Student $student): void {
            if (empty($student->qr_token)) {
                $student->qr_token = self::generateQrToken($student->nis);
            }
        });
    }

    public static function generateQrToken(?string $nis = null): string
    {
        $cleanNis = preg_replace('/[^A-Za-z0-9]/', '', (string) $nis) ?: 'STD';

        do {
            $token = 'SMPNU-' . strtoupper($cleanNis) . '-' . strtoupper(Str::random(6));
        } while (self::where('qr_token', $token)->exists());

        return $token;
    }

    public function ensureQrToken(): string
    {
        if (empty($this->qr_token)) {
            $this->qr_token = self::generateQrToken($this->nis);
            $this->saveQuietly();
        }

        return $this->qr_token;
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function classes(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class, 'student_id');
    }
}
