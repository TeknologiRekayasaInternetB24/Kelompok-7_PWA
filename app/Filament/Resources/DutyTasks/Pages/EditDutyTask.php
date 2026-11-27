<?php

namespace App\Filament\Resources\DutyTasks\Pages;

use App\Filament\Resources\DutyTasks\DutyTaskResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDutyTask extends EditRecord
{
    protected static string $resource = DutyTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
