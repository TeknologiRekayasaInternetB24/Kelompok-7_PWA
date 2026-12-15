<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\ScheduleRequest;
use App\Models\DutySchedule;
use App\Models\DutyTask;
use App\Models\Resident;
use App\Support\Asrama\Wib;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $date = Wib::parse($request->query('tanggal'));
        $list = DutySchedule::with(['resident.room', 'task'])->whereDate('duty_date', $date->toDateString())->orderBy('duty_task_id')->get();

        return view('asrama.spv.jadwal', [
            'date' => $date, 'list' => $list,
            'residents' => Resident::active()->orderBy('full_name')->get(['id', 'full_name']),
            'tasks' => DutyTask::where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    private function warnings(DutySchedule $s): array
    {
        $w = [];
        $other = DutySchedule::with('task')->where('resident_id', $s->resident_id)->whereDate('duty_date', $s->duty_date)->where('id', '!=', $s->id)->get();
        if ($other->isNotEmpty()) {
            $w[] = 'Peringatan: penghuni ini juga bertugas '.$other->pluck('task.name')->join(', ').' pada tanggal yang sama.';
        }
        $same = DutySchedule::with('resident')->where('duty_task_id', $s->duty_task_id)->whereDate('duty_date', $s->duty_date)->where('id', '!=', $s->id)->get();
        if ($same->isNotEmpty()) {
            $w[] = 'Info: tugas ini juga dipegang '.$same->pluck('resident.full_name')->join(', ').'.';
        }

        return $w;
    }

    public function store(ScheduleRequest $request)
    {
        $s = DutySchedule::create($request->validated());

        return redirect()->route('spv.jadwal', ['tanggal' => $request->duty_date])
            ->with('toast', 'Jadwal piket ditambahkan.')->with('warn', $this->warnings($s));
    }

    public function update(ScheduleRequest $request, DutySchedule $schedule)
    {
        $schedule->update($request->validated());

        return redirect()->route('spv.jadwal', ['tanggal' => $request->duty_date])
            ->with('toast', 'Jadwal piket diperbarui.')->with('warn', $this->warnings($schedule));
    }

    public function destroy(DutySchedule $schedule)
    {
        $date = $schedule->duty_date->toDateString();
        if ($schedule->photos()->exists()) {
            return back()->with('error', 'Jadwal sudah punya foto bukti, tidak dapat dihapus.');
        }
        $schedule->delete();

        return redirect()->route('spv.jadwal', ['tanggal' => $date])->with('toast', 'Jadwal dihapus.');
    }
}
