<?php

namespace App\Filament\Resources\Rooms\Pages;

use App\Filament\Resources\Rooms\RoomResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRooms extends ListRecords
{
    protected static string $resource = RoomResource::class;

    protected ?string $subheading = 'Penambahan kamar baru dilakukan di sini. Pengelolaan kapasitas, status perbaikan, dan penempatan penghuni dikelola oleh SPV di /spv/kamar.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
