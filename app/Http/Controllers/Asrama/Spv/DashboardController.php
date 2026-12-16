<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Models\DutySchedule;
use App\Models\HabitLog;
use App\Models\PasswordResetRequest;
use App\Models\Resident;
use App\Support\Asrama\Wib;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Wib::today();
        $d = $today->toDateString();
        $active = Resident::active()->count();

        $filledToday = HabitLog::whereDate('log_date', $d)->distinct()->count('resident_id');
        $belumHabit = Resident::active()->with('room')
            ->whereDoesntHave('habitLogs', fn ($q) => $q->whereDate('log_date', $d))->orderBy('full_name')->get();
        $piket = DutySchedule::with(['resident', 'task', 'photos'])->whereDate('duty_date', $d)->get();

        // Jumlah penghuni mengisi per hari, 6 bulan terakhir (satu query)
        $from = $today->copy()->subMonths(5)->startOfMonth();
        $perDay = HabitLog::whereDate('log_date', '>=', $from->toDateString())->whereDate('log_date', '<=', $d)
            ->selectRaw('log_date, count(distinct resident_id) as n')->groupBy('log_date')->get()
            ->mapWithKeys(fn ($r) => [substr((string) $r->log_date, 0, 10) => (int) $r->n]);
        $pct = fn (int $n, int $days) => $active ? min(100, (int) round($n * 100 / ($active * max(1, $days)))) : 0;

        $daily = collect(range(6, 0))->map(function ($i) use ($today, $perDay, $pct) {
            $day = $today->copy()->subDays($i);

            return ['label' => $day->translatedFormat('D d'), 'pct' => $pct($perDay[$day->toDateString()] ?? 0, 1)];
        });
        $weekly = collect(range(3, 0))->map(function ($i) use ($today, $perDay, $pct) {
            $start = $today->copy()->startOfWeek()->subWeeks($i);
            $end = $i === 0 ? $today->copy() : $start->copy()->endOfWeek()->startOfDay();
            $sum = 0;
            for ($c = $start->copy(); $c->lte($end); $c->addDay()) {
                $sum += $perDay[$c->toDateString()] ?? 0;
            }

            return ['label' => $start->format('d/m'), 'pct' => $pct($sum, (int) $start->diffInDays($end) + 1)];
        });
        $monthly = collect(range(5, 0))->map(function ($i) use ($today, $perDay, $pct) {
            $start = $today->copy()->startOfMonth()->subMonths($i);
            $end = $i === 0 ? $today->copy() : $start->copy()->endOfMonth()->startOfDay();
            $sum = 0;
            for ($c = $start->copy(); $c->lte($end); $c->addDay()) {
                $sum += $perDay[$c->toDateString()] ?? 0;
            }

            return ['label' => $start->translatedFormat('M'), 'pct' => $pct($sum, (int) $start->diffInDays($end) + 1)];
        });

        return view('asrama.spv.dashboard', [
            'today' => $today, 'active' => $active, 'filledToday' => $filledToday, 'belumHabit' => $belumHabit,
            'piket' => $piket, 'compliance' => $pct($filledToday, 1),
            'pendingVerifications' => DutySchedule::pendingVerification()->count(),
            'pendingResets' => PasswordResetRequest::pending()->count(),
            'charts' => ['Harian' => $daily, 'Mingguan' => $weekly, 'Bulanan' => $monthly],
        ]);
    }
}
