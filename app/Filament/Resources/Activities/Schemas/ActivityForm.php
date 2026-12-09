<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Kegiatan')
                    ->required(),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                DatePicker::make('activity_date')
                    ->label('Tanggal Kegiatan')
                    ->required(),
                DatePicker::make('week_start')
                    ->label('Awal Pekan')
                    ->required(),
                TimePicker::make('start_time')
                    ->label('Jam Mulai'),
                TimePicker::make('end_time')
                    ->label('Jam Selesai'),
                TextInput::make('duration_minutes')
                    ->label('Durasi (Menit)')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('points')
                    ->label('Poin')
                    ->required()
                    ->numeric()
                    ->default(1),
            ]);
    }
}
