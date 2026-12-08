<?php

namespace App\Filament\Resources\Spvs\Pages;

use App\Filament\Resources\Spvs\SpvResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditSpv extends EditRecord
{
    protected static string $resource = SpvResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($this->record->user) {
            $data['username'] = $this->record->user->username;
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            if ($record->user) {
                $userData = [
                    'name' => $data['full_name'],
                    'username' => $data['username'],
                ];

                if (filled($data['password'] ?? null)) {
                    $userData['password'] = $data['password'];
                }

                $record->user->update($userData);
            }

            unset($data['username']);
            $record->update($data);

            return $record;
        });
    }
}
