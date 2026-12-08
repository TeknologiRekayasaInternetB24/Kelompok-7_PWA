<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Models\HabitLog;
use App\Models\Resident;
use App\Models\Room;
use App\Services\Asrama\HabitRecap;
use App\Support\Asrama\Wib;
use Illuminate\Http\Request;

class RecapController extends Controller
{
    private function rows(Request $request): array
    {
        $date = Wib::parse($request->query('tanggal'));
        $habits = HabitRecap::activeHabits();
        $q = Resident::active()->with('room')->orderBy('full_name');
        if ($room = $request->query('kamar')) {
            $q->where('room_id', $room);
        }
        $residents = $q->get();
        $logs = HabitLog::whereDate('log_date', $date->toDateString())->whereIn('resident_id', $residents->pluck('id'))->get()->groupBy('resident_id');

        $rows = $residents->map(function ($r) use ($logs, $habits) {
            $l = $logs->get($r->id, collect());
            return ['resident' => $r, 'filled' => $l->count(), 'done' => $l->where('is_done', true)->count(), 'total' => $habits->count()];
        });
        $status = $request->query('status');
        if ($status === 'sudah') {
            $rows = $rows->filter(fn ($r) => $r['filled'] > 0);
        } elseif ($status === 'belum') {
            $rows = $rows->filter(fn ($r) => $r['filled'] === 0);
        }

        return [$date, $rows->values(), $habits];
    }

    public function index(Request $request)
    {
        [$date, $rows] = $this->rows($request);

        return view('asrama.spv.rekap', ['date' => $date, 'rows' => $rows, 'rooms' => Room::orderBy('room_number')->get()]);
    }

    public function export(Request $request)
    {
        [$date, $rows] = $this->rows($request);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nama', 'Kamar', 'Habit terisi', 'Habit tuntas', 'Total habit', 'Persen']);
            foreach ($rows as $r) {
                fputcsv($out, [$r['resident']->full_name, $r['resident']->room?->room_number, $r['filled'], $r['done'], $r['total'],
                    $r['total'] ? round($r['done'] * 100 / $r['total']).'%' : '0%']);
            }
            fclose($out);
        }, 'rekap-habit-'.$date->toDateString().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function show(Request $request, Resident $resident)
    {
        $month = Wib::parse($request->query('bulan') ? $request->query('bulan').'-01' : null, Wib::today()->startOfMonth())->startOfMonth();
        $map = HabitRecap::monthMap($resident->id, $month);
        $today = Wib::today();

        return view('asrama.spv.rekap-detail', [
            'resident' => $resident->load('room'), 'month' => $month, 'map' => $map,
            'unmetWeek' => HabitRecap::unmet($resident->id, $today->copy()->startOfWeek(), $today),
            'unmetMonth' => HabitRecap::unmet($resident->id, $today->copy()->startOfMonth(), $today),
        ]);
    }
}
