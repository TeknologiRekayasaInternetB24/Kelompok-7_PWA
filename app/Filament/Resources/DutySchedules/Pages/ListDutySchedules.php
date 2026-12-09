<?php

namespace App\Filament\Resources\DutySchedules\Pages;

use App\Filament\Resources\DutySchedules\DutyScheduleResource;
use Filament\Resources\Pages\ListRecords;

class ListDutySchedules extends ListRecords
{
    protected static string $resource = DutyScheduleResource::class;

    protected ?string $subheading = 'Mode pantau (Read-Only). Penambahan dan perubahan jadwal piket harian difokuskan di panel SPV (/spv/jadwal).';

    protected function getHeaderActions(): array
    {
        return [];
    }
}
