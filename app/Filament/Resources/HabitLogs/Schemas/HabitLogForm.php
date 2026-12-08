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
                    ->relationship('resident', 'id')
                    ->required(),
                Select::make('habit_id')
                    ->relationship('habit', 'name')
                    ->required(),
                DatePicker::make('log_date')
                    ->required(),
                TextInput::make('value')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('habit_target_id')
                    ->numeric(),
                DatePicker::make('week_start'),
                DatePicker::make('month_start'),
                Toggle::make('is_done')
                    ->required(),
                TextInput::make('note'),
                DateTimePicker::make('submitted_at')
                    ->required(),
            ]);
    }
}
