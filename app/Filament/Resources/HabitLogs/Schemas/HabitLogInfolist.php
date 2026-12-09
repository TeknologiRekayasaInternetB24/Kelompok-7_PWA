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
                TextEntry::make('resident.full_name')
                    ->label('Penghuni'),
                TextEntry::make('habit.name')
                    ->label('Amalan'),
                TextEntry::make('log_date')
                    ->label('Tanggal')
                    ->date(),
                TextEntry::make('value')
                    ->label('Nilai')
                    ->numeric(),
                IconEntry::make('is_done')
                    ->label('Tercapai')
                    ->boolean(),
                TextEntry::make('note')
                    ->label('Catatan')
                    ->placeholder('-'),
                TextEntry::make('submitted_at')
                    ->label('Waktu Simpan')
                    ->dateTime(),
            ]);
    }
}
