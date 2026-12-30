<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class AcademicYear extends Model
{
    protected $fillable = [
        'name',
        'semester',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (AcademicYear $year): void {
            if ($year->is_active) {
                self::where('id', '!=', $year->id)->where('is_active', true)->update(['is_active' => false]);
            }
            Cache::forget('active_academic_year');
        });

        static::deleted(fn () => Cache::forget('active_academic_year'));
    }

    public static function active(): ?self
    {
        return Cache::remember('active_academic_year', now()->addMinutes(10), function () {
            return self::where('is_active', true)->first();
        });
    }

    public function getLabelAttribute(): string
    {
        return "{$this->name} ({$this->semester})";
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class, 'academic_year_id');
    }
}
