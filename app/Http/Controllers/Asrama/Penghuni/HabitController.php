<?php

namespace App\Http\Controllers\Asrama\Penghuni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\SimpanHabitRequest;
use App\Models\HabitLog;
use App\Services\Asrama\HabitRecap;
use App\Support\Asrama\Wib;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function index(Request $request)
    {
        $resident = auth()->user()->resident;
        $today = Wib::today();
        $date = Wib::parse($request->query('tanggal'));
        if ($date->gt($today)) {
            $date = $today;
        }
        $month = Wib::parse($request->query('bulan') ? $request->query('bulan').'-01' : null, $today->copy()->startOfMonth())->startOfMonth();

        $habits = HabitRecap::activeHabits();
        $targets = HabitRecap::targetsOn($date);
        $logs = $resident ? HabitLog::where('resident_id', $resident->id)->whereDate('log_date', $date->toDateString())->get()->keyBy('habit_id') : collect();
        $map = $resident ? HabitRecap::monthMap($resident->id, $month) : [];
        $avg = count($map) ? (int) round(array_sum($map) / count($map)) : 0;
        $daysFull = collect($map)->filter(fn ($p) => $p >= 80)->count();

        return view('asrama.penghuni.habit', compact('resident', 'today', 'date', 'month', 'habits', 'targets', 'logs', 'map', 'avg', 'daysFull'));
    }

    public function store(SimpanHabitRequest $request)
    {
        $resident = auth()->user()->resident;
        abort_unless($resident && $resident->status === 'aktif', 403, 'Akun Anda belum terhubung dengan data penghuni aktif.');

        $nilai = $request->input('nilai', []);
        foreach (HabitRecap::activeHabits() as $h) {
            $val = (int) ($nilai[$h->id] ?? 0);
            if ($h->type === 'boolean') {
                $val = $val > 0 ? 1 : 0;
            } elseif ($h->max_value) {
                $val = min($val, (int) $h->max_value);
            }
            // whereDate agar cocok di MySQL (DATE) maupun SQLite (disimpan sebagai datetime string)
            $log = HabitLog::where('resident_id', $resident->id)->where('habit_id', $h->id)
                ->whereDate('log_date', $request->tanggal)->first()
                ?? new HabitLog(['resident_id' => $resident->id, 'habit_id' => $h->id, 'log_date' => $request->tanggal]);
            $log->fill(['value' => $val, 'submitted_at' => Wib::now()->utc()])->save();
        }

        return redirect()->route('app.habit', ['tanggal' => $request->tanggal])->with('toast', 'Daily habit tersimpan.');
    }
}
