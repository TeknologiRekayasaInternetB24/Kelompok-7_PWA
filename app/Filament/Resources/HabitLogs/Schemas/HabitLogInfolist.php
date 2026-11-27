<?php

namespace App\Filament\Resources\HabitLogs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class HabitLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('resident.id')
                    ->label('Resident'),
                TextEntry::make('habit.name')
                    ->label('Habit'),
                TextEntry::make('log_date')
                    ->date(),
                TextEntry::make('value')
                    ->numeric(),
                TextEntry::make('habit_target_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('week_start')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('month_start')
                    ->date()
                    ->placeholder('-'),
                IconEntry::make('is_done')
                    ->boolean(),
                TextEntry::make('note')
                    ->placeholder('-'),
                TextEntry::make('submitted_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
