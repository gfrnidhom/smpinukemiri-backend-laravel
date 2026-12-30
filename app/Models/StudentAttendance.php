<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class StudentAttendance extends Model
{
    public const STATUS_HADIR = 'hadir';
    public const STATUS_TERLAMBAT = 'terlambat';
    public const STATUS_IZIN = 'izin';
    public const STATUS_SAKIT = 'sakit';
    public const STATUS_ALPHA = 'alpha';

    protected $fillable = [
        'student_id',
        'class_id',
        'academic_year_id',
        'attendance_date',
        'status',
        'check_in_time',
        'check_out_time',
        'note',
        'recorded_by',
    ];

    public const CACHE_VERSION_KEY = 'attendance_stats_cache_version';

    protected static function booted(): void
    {
        static::saved(fn () => self::bumpCacheVersion());
        static::deleted(fn () => self::bumpCacheVersion());
    }

    public static function cacheVersion(): int
    {
        return (int) Cache::get(self::CACHE_VERSION_KEY, 1);
    }

    public static function bumpCacheVersion(): void
    {
        Cache::forever(self::CACHE_VERSION_KEY, self::cacheVersion() + 1);
    }

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_HADIR => 'Hadir',
            self::STATUS_TERLAMBAT => 'Terlambat',
            self::STATUS_IZIN => 'Izin',
            self::STATUS_SAKIT => 'Sakit',
            self::STATUS_ALPHA => 'Alpha',
        ];
    }

    public static function statusShortLabels(): array
    {
        return [
            self::STATUS_HADIR => 'H',
            self::STATUS_TERLAMBAT => 'T',
            self::STATUS_IZIN => 'I',
            self::STATUS_SAKIT => 'S',
            self::STATUS_ALPHA => 'A',
        ];
    }

    public static function statusColors(): array
    {
        return [
            self::STATUS_HADIR => 'success',
            self::STATUS_TERLAMBAT => 'warning',
            self::STATUS_IZIN => 'info',
            self::STATUS_SAKIT => 'primary',
            self::STATUS_ALPHA => 'danger',
        ];
    }

    public static function statusHexColors(): array
    {
        return [
            self::STATUS_HADIR => '#10b981',     // Emerald
            self::STATUS_TERLAMBAT => '#f59e0b', // Amber
            self::STATUS_IZIN => '#3b82f6',      // Blue
            self::STATUS_SAKIT => '#8b5cf6',     // Violet
            self::STATUS_ALPHA => '#ef4444',     // Red
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusOptions()[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::statusColors()[$this->status] ?? 'gray';
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('attendance_date', $date);
    }

    public function scopeForClass(Builder $query, ?int $classId): Builder
    {
        return $query->when($classId, fn (Builder $q) => $q->where('class_id', $classId));
    }

    public function scopeBetweenDates(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('attendance_date', [$startDate, $endDate]);
    }
}
