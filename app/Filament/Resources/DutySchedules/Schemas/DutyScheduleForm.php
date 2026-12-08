<?php

namespace App\Filament\Resources\DutySchedules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DutyScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('resident_id')
                    ->relationship('resident', 'id')
                    ->required(),
                TextInput::make('duty_task_id')
                    ->required()
                    ->numeric(),
                DatePicker::make('duty_date')
                    ->required(),
                Select::make('status')
                    ->options(['dijadwalkan' => 'Dijadwalkan', 'selesai' => 'Selesai', 'terlewat' => 'Terlewat'])
                    ->default('dijadwalkan')
                    ->required(),
                DateTimePicker::make('completed_at'),
            ]);
    }
}
