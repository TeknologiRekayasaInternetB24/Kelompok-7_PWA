<?php

namespace App\Filament\Resources\Residents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResidentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('room_id')
                    ->relationship('room', 'id'),
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('origin_city')
                    ->required(),
                TextInput::make('campus')
                    ->required(),
                TextInput::make('study_program')
                    ->required(),
                TextInput::make('batch_year')
                    ->required()
                    ->numeric(),
                DatePicker::make('move_in_date'),
                DatePicker::make('study_end_date'),
                DatePicker::make('move_out_date'),
                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'keluar' => 'Keluar'])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
