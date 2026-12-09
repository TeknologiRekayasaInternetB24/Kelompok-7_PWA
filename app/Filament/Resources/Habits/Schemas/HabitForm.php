<?php

namespace App\Filament\Resources\Habits\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HabitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Amalan')
                    ->required(),
                TextInput::make('description')
                    ->label('Deskripsi'),
                Select::make('type')
                    ->label('Tipe Isian')
                    ->options(['boolean' => 'Ya / Tidak', 'count' => 'Angka / Hitungan'])
                    ->default('boolean')
                    ->required(),
                TextInput::make('unit')
                    ->label('Satuan (mis. rakaat, halaman)'),
                TextInput::make('max_value')
                    ->label('Nilai Maksimal')
                    ->numeric(),
                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->required(),
            ]);
    }
}
