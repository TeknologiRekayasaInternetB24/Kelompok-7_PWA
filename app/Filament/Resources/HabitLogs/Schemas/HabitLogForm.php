<?php

namespace App\Filament\Resources\HabitLogs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HabitLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('resident_id')
                    ->label('Penghuni')
                    ->relationship('resident', 'full_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('habit_id')
                    ->label('Amalan')
                    ->relationship('habit', 'name')
                    ->required(),
                DatePicker::make('log_date')
                    ->label('Tanggal')
                    ->required(),
                TextInput::make('value')
                    ->label('Nilai')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                Toggle::make('is_done')
                    ->label('Tercapai')
                    ->required(),
                TextInput::make('note')
                    ->label('Catatan'),
                DateTimePicker::make('submitted_at')
                    ->label('Waktu Simpan')
                    ->required(),
            ]);
    }
}
