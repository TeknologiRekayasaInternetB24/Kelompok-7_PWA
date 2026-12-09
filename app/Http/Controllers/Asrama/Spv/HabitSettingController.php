<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\HabitRequest;
use App\Models\Habit;
use App\Models\HabitTarget;
use App\Services\Asrama\HabitRecap;
use App\Support\Asrama\Wib;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HabitSettingController extends Controller
{
    public function index()
    {
        $today = Wib::today();

        return view('asrama.spv.habit', [
            'habits' => Habit::with(['targets' => fn ($q) => $q->orderByDesc('effective_from')])->orderBy('sort_order')->orderBy('id')->get(),
            'activeTargetIds' => HabitRecap::targetsOn($today)->pluck('id')->all(),
            'todayDate' => $today->toDateString(),
        ]);
    }

    public function store(HabitRequest $request)
    {
        Habit::create($request->safe()->only(['name', 'description', 'type', 'unit', 'max_value']) + [
            'sort_order' => $request->integer('sort_order'), 'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('toast', 'Habit ditambahkan. Atur target agar tuntas dihitung.');
    }

    public function update(HabitRequest $request, Habit $habit)
    {
        $habit->update($request->safe()->only(['name', 'description', 'type', 'unit', 'max_value']) + [
            'sort_order' => $request->integer('sort_order'), 'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('toast', 'Habit diperbarui.');
    }

    public function target(Request $request, Habit $habit)
    {
        $data = $request->validate([
            'effective_from' => ['required', 'date_format:Y-m-d'],
            'target_value' => ['required', 'numeric', 'min:0', 'max:9999'],
            'target_period' => ['required', 'in:harian,mingguan'],
            'label' => ['nullable', 'string', 'max:255'],
        ]);
        HabitTarget::updateOrCreate(['habit_id' => $habit->id, 'effective_from' => $data['effective_from']], $data);

        return back()->with('toast', 'Target disimpan.');
    }

    public function updateTarget(Request $request, Habit $habit, HabitTarget $target)
    {
        abort_unless($target->habit_id === $habit->id, 404);

        $data = $request->validate([
            'effective_from' => [
                'required',
                'date_format:Y-m-d',
                Rule::unique('habit_targets', 'effective_from')
                    ->where('habit_id', $habit->id)
                    ->ignore($target->id),
            ],
            'target_value' => ['required', 'numeric', 'min:0', 'max:9999'],
            'target_period' => ['required', 'in:harian,mingguan'],
            'label' => ['nullable', 'string', 'max:255'],
        ]);

        $target->update($data);

        return back()->with('toast', 'Target diperbarui.');
    }

    public function destroyTarget(Habit $habit, HabitTarget $target)
    {
        abort_unless($target->habit_id === $habit->id, 404);

        $target->delete();

        return back()->with('toast', 'Target dihapus.');
    }
}
