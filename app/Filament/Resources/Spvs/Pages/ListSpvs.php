<?php

namespace App\Filament\Resources\Spvs\Pages;

use App\Filament\Resources\Spvs\SpvResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpvs extends ListRecords
{
    protected static string $resource = SpvResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
