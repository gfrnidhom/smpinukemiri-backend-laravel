<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SchoolHoliday extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'name',
        'type',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public static function findByDate(string $date): ?self
    {
        if (! Schema::hasTable('school_holidays')) {
            return null;
        }

        return static::query()->whereDate('date', $date)->first();
    }

    /**
     * @return array<string, string> Map of Y-m-d => Holiday Name
     */
    public static function mapForYear(int $year): array
    {
        if (! Schema::hasTable('school_holidays')) {
            return [];
        }

        return static::query()
            ->whereYear('date', $year)
            ->get()
            ->mapWithKeys(fn (self $holiday) => [$holiday->date->toDateString() => $holiday->name])
            ->all();
    }
}
