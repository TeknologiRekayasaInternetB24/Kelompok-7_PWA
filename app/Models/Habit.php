<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Habit extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function targets(): HasMany
    {
        return $this->hasMany(HabitTarget::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    /**
     * Place the given habit at a 1-based position and reindex all habits sequentially without duplicates.
     */
    public static function placeAtOrder(self $habit, ?int $desiredOrder = null): void
    {
        DB::transaction(function () use ($habit, $desiredOrder): void {
            $all = self::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $currentIndex = $all->search(fn (self $item): bool => $item->id === $habit->id);
            $currentPosition = $currentIndex !== false ? $currentIndex + 1 : $all->count();

            $others = $all->reject(fn (self $item): bool => $item->id === $habit->id)->values();
            $total = $others->count() + 1;
            $targetPosition = $desiredOrder === null
                ? max(1, min($total, $currentPosition))
                : max(1, min($total, $desiredOrder));

            $others->splice($targetPosition - 1, 0, [$habit]);

            foreach ($others->values() as $index => $item) {
                $order = $index + 1;
                if ((int) $item->sort_order !== $order) {
                    self::whereKey($item->id)->update(['sort_order' => $order]);
                    if ($item->id === $habit->id) {
                        $habit->sort_order = $order;
                    }
                }
            }
        });
    }
}
