<?php

namespace App\Http\Controllers\Asrama\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\DutySchedule;
use App\Models\HabitLog;
use App\Models\Resident;
use App\Services\Asrama\HabitRecap;
use App\Support\Asrama\Wib;

class HomeController extends Controller
{
    public function index()
    {
        $resident = auth()->user()->resident?->load('room');
        $today = Wib::today();
        $todayStr = $today->toDateString();

        $habits = HabitRecap::activeHabits();
        $myLogs = $resident ? HabitLog::where('resident_id', $resident->id)->whereDate('log_date', $todayStr)->get() : collect();
        $myDone = $myLogs->where('is_done', true)->count();

        $belumHabit = Resident::active()->with('room')
            ->whereDoesntHave('habitLogs', fn ($q) => $q->whereDate('log_date', $todayStr))
            ->orderBy('full_name')->get();

        $piketHariIni = DutySchedule::with(['resident', 'task'])->whereDate('duty_date', $todayStr)->orderBy('id')->get();
        $belumPiket = $piketHariIni->filter(fn (DutySchedule $p): bool => $p->status === 'dijadwalkan' || $p->verification_status === 'ditolak');

        $week = $resident ? HabitRecap::unmet($resident->id, $today->copy()->startOfWeek(), $today) : collect();
        $month = $resident ? HabitRecap::unmet($resident->id, $today->copy()->startOfMonth(), $today) : collect();

        return view('asrama.penghuni.home', compact(
            'resident', 'today', 'habits', 'myLogs', 'myDone', 'belumHabit', 'piketHariIni', 'belumPiket', 'week', 'month'
        ));
    }
}
