<?php

namespace App\Filament\Widgets;

use App\Models\Resident;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class HabitMissingTable extends TableWidget
{
    protected static ?string $heading = 'Belum isi amal yaumi hari ini';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Resident::active()
                ->whereDoesntHave('habitLogs', fn ($q) => $q->whereDate('log_date', today())))
            ->columns([
                TextColumn::make('full_name')->label('Nama')->searchable(),
                TextColumn::make('room.room_number')->label('No Kamar')->placeholder('-'),
                TextColumn::make('campus')->label('Kampus'),
            ])
            ->paginated([10, 25]);
    }
}
