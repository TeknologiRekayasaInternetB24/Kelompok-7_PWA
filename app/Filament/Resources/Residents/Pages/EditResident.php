<?php

namespace App\Filament\Resources\Residents\Pages;

use App\Filament\Resources\Residents\ResidentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditResident extends EditRecord
{
    protected static string $resource = ResidentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['username'] = $this->record->user?->username;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            if ($record->user) {
                $userData = [
                    'name' => $data['full_name'],
                    'username' => $data['username'],
                    'is_active' => ($data['status'] ?? $record->status) === 'aktif',
                ];

                if (filled($data['password'] ?? null)) {
                    $userData['password'] = $data['password'];
                }

                $record->user->update($userData);
            }

            unset($data['username'], $data['password']);
            $record->update($data);

            return $record;
        });
    }
}
