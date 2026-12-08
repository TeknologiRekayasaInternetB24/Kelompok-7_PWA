<?php

namespace App\Filament\Resources\Spvs\Pages;

use App\Filament\Resources\Spvs\SpvResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateSpv extends CreateRecord
{
    protected static string $resource = SpvResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['full_name'],
                'username' => $data['username'],
                'password' => $data['password'],
                'role' => 'pengurus',
                'is_active' => true,
            ]);

            unset($data['username']);
            $data['user_id'] = $user->id;
            $data['status'] = 'aktif';

            return static::getModel()::create($data);
        });
    }
}
