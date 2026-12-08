<?php

namespace App\Filament\Resources\DutySchedules\Pages;

use App\Filament\Resources\DutySchedules\DutyScheduleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDutySchedule extends EditRecord
{
    protected static string $resource = DutyScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
