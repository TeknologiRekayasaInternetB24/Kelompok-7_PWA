<?php

namespace App\Filament\Resources\Habits\Pages;

use App\Filament\Resources\Habits\HabitResource;
use App\Models\Habit;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHabit extends EditRecord
{
    protected static string $resource = HabitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        if ($this->record instanceof Habit) {
            Habit::placeAtOrder($this->record, (int) $this->record->sort_order);
        }
    }
}
