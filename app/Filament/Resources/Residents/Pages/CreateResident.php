<?php

namespace App\Filament\Resources\Residents\Pages;

use App\Filament\Resources\Residents\ResidentResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateResident extends CreateRecord
{
    protected static string $resource = ResidentResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['full_name'],
                'username' => $data['username'],
                'password' => $data['password'],
                'role' => 'penghuni',
                'is_active' => ($data['status'] ?? 'aktif') === 'aktif',
            ]);

            unset($data['username'], $data['password']);
            $data['user_id'] = $user->id;

            return static::getModel()::create($data);
        });
    }
}
