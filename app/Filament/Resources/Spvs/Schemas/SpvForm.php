<?php

namespace App\Filament\Resources\Spvs\Schemas;

use App\Models\Spv;
use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpvForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->label('Nama Pengurus')
                    ->required()
                    ->maxLength(255),
                TextInput::make('username')
                    ->label('Akun User')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        table: User::class,
                        column: 'username',
                        ignorable: fn (?Spv $record) => $record?->user,
                    )
                    ->helperText('Username untuk akun login SPV (role pengurus).'),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->maxLength(255)
                    ->helperText('Wajib diisi saat membuat SPV baru. Kosongkan saat edit jika tidak ingin mengubah password.'),
                TextInput::make('position')
                    ->label('Jabatan')
                    ->maxLength(255),
            ]);
    }
}
