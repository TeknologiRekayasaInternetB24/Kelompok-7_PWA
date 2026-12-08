<?php

namespace App\Filament\Widgets;

use App\Models\DutySchedule;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class DutyTodayTable extends TableWidget
{
    protected static ?string $heading = 'Petugas piket hari ini';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => DutySchedule::with(['resident', 'task'])->withCount('photos')
                ->whereDate('duty_date', today()))
            ->columns([
                TextColumn::make('resident.full_name')->label('Petugas'),
                TextColumn::make('task.name')->label('Tugas'),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    'selesai' => 'success', 'terlewat' => 'danger', default => 'warning',
                }),
                TextColumn::make('photos_count')->label('Bukti foto'),
            ])
            ->paginated(false);
    }
}
