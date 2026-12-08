<?php

namespace App\Filament\Resources\DutyTasks\Pages;

use App\Filament\Resources\DutyTasks\DutyTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDutyTasks extends ListRecords
{
    protected static string $resource = DutyTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
