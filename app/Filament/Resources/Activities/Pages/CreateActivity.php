<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use App\Models\ActivityParticipant;
use App\Models\Resident;
use Filament\Resources\Pages\CreateRecord;

class CreateActivity extends CreateRecord
{
    protected static string $resource = ActivityResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        $rows = Resident::active()->pluck('id')->map(fn ($id) => [
            'activity_id' => $this->record->id, 'resident_id' => $id,
            'recorded_by' => auth()->id(), 'created_at' => now(), 'updated_at' => now(),
        ])->all();
        ActivityParticipant::insert($rows);
    }
}
