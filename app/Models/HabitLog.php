<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HabitLog extends Model
{
    protected $guarded = [];
    protected $casts = ['log_date' => 'date', 'week_start' => 'date', 'month_start' => 'date',
                        'is_done' => 'boolean', 'submitted_at' => 'datetime'];

    protected static function booted(): void
    {
        static::saving(function (HabitLog $log) {
            // Target yang berlaku pada tanggal isian = target terbaru dengan effective_from <= log_date
            $target = HabitTarget::where('habit_id', $log->habit_id)
                ->whereDate('effective_from', '<=', $log->log_date)
                ->orderByDesc('effective_from')->first();

            $log->habit_target_id = $target?->id;
            $log->week_start  = $log->log_date->copy()->startOfWeek(Carbon::MONDAY);
            $log->month_start = $log->log_date->copy()->startOfMonth();
            $log->is_done     = $target && $log->value >= $target->target_value;
        });
    }

    public function resident(): BelongsTo { return $this->belongsTo(Resident::class); }
    public function habit(): BelongsTo { return $this->belongsTo(Habit::class); }
    public function target(): BelongsTo { return $this->belongsTo(HabitTarget::class, 'habit_target_id'); }
}
