<?php

namespace App\Filament\Resources\Habits\Pages;

use App\Filament\Resources\Habits\HabitResource;
use App\Models\Habit;
use Filament\Resources\Pages\CreateRecord;

class CreateHabit extends CreateRecord
{
    protected static string $resource = HabitResource::class;

    protected function afterCreate(): void
    {
        if ($this->record instanceof Habit) {
            Habit::placeAtOrder($this->record, (int) $this->record->sort_order);
        }
    }
}
