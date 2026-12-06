<?php

namespace App\Services\Asrama;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\HabitTarget;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class HabitRecap
{
    /** Target terbaru (effective_from <= tanggal) per habit_id. */
    public static function targetsOn(Carbon $date): Collection
    {
        return HabitTarget::whereDate('effective_from', '<=', $date->toDateString())
            ->orderBy('effective_from')->get()->groupBy('habit_id')->map->last();
    }

    public static function activeHabits(): Collection
    {
        return Habit::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }

    /** Habit yang belum terpenuhi dalam rentang tanggal untuk satu penghuni. */
    public static function unmet(int $residentId, Carbon $from, Carbon $to): Collection
    {
        $habits = self::activeHabits();
        $targets = self::targetsOn($to);
        $days = (int) abs($from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay())) + 1;
        $logs = HabitLog::where('resident_id', $residentId)
            ->whereBetween('log_date', [$from->toDateString(), $to->toDateString()])
            ->get()->groupBy('habit_id');

        return $habits->map(function ($h) use ($targets, $logs, $days) {
            $weekly = ($targets[$h->id]->target_period ?? 'harian') === 'mingguan';
            $done = $logs->get($h->id, collect())->where('is_done', true);
            $expected = $weekly ? max(1, (int) ceil($days / 7)) : $days;
            $got = $weekly ? $done->pluck('week_start')->map(fn ($d) => (string) $d)->unique()->count() : $done->count();

            return ['habit' => $h, 'done' => $got, 'expected' => $expected, 'weekly' => $weekly];
        })->filter(fn ($r) => $r['done'] < $r['expected'])->values();
    }

    /** date => persen habit selesai (0..100) untuk heatmap bulanan. */
    public static function monthMap(int $residentId, Carbon $month): array
    {
        $total = max(1, self::activeHabits()->count());
        $rows = HabitLog::where('resident_id', $residentId)
            ->whereBetween('log_date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->get()->groupBy(fn ($l) => $l->log_date->toDateString());

        return $rows->map(fn ($g) => (int) round($g->where('is_done', true)->count() * 100 / $total))->all();
    }
}
