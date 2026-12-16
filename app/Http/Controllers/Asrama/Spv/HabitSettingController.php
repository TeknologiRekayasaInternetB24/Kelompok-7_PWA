<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\HabitRequest;
use App\Models\Habit;
use App\Models\HabitTarget;
use App\Services\Asrama\HabitRecap;
use App\Support\Asrama\Wib;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HabitSettingController extends Controller
{
    public function index(): View
    {
        $today = Wib::today();
        $habits = Habit::with(['targets' => fn ($q) => $q->orderByDesc('effective_from')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('asrama.spv.habit', [
            'habits' => $habits,
            'nextSortOrder' => $habits->count() + 1,
            'activeTargetIds' => HabitRecap::targetsOn($today)->pluck('id')->all(),
            'todayDate' => $today->toDateString(),
        ]);
    }

    public function store(HabitRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $nextOrder = ((int) Habit::max('sort_order')) + 1;
            $habit = Habit::create($request->safe()->only(['name', 'description', 'type', 'unit', 'max_value']) + [
                'sort_order' => $nextOrder,
                'is_active' => $request->boolean('is_active', true),
            ]);

            Habit::placeAtOrder(
                $habit,
                $request->filled('sort_order') ? $request->integer('sort_order') : null,
            );
        });

        return back()->with('toast', 'Habit ditambahkan. Atur target agar tuntas dihitung.');
    }

    public function update(HabitRequest $request, Habit $habit): RedirectResponse
    {
        DB::transaction(function () use ($request, $habit): void {
            $habit->update($request->safe()->only(['name', 'description', 'type', 'unit', 'max_value']) + [
                'is_active' => $request->boolean('is_active'),
            ]);

            Habit::placeAtOrder(
                $habit,
                $request->filled('sort_order') ? $request->integer('sort_order') : null,
            );
        });

        return back()->with('toast', 'Habit diperbarui.');
    }

    public function move(Request $request, Habit $habit): RedirectResponse
    {
        $data = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        DB::transaction(function () use ($habit, $data): void {
            $all = Habit::query()->orderBy('sort_order')->orderBy('id')->lockForUpdate()->get();
            $currentIndex = $all->search(fn (Habit $item): bool => $item->id === $habit->id);
            $currentPosition = $currentIndex !== false ? $currentIndex + 1 : 1;
            $desiredOrder = $data['direction'] === 'up'
                ? max(1, $currentPosition - 1)
                : min($all->count(), $currentPosition + 1);

            Habit::placeAtOrder($habit, $desiredOrder);
        });

        return back()->with('toast', 'Urutan habit diperbarui.');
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
