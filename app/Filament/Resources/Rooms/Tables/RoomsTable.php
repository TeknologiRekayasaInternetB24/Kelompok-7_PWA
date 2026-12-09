<?php

namespace App\Filament\Resources\Rooms\Tables;

use App\Models\Room;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RoomsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('room_number')
            ->columns([
                TextColumn::make('room_number')
                    ->label('Nomor Kamar')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('active_residents_count')
                    ->label('Terisi')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('capacity')
                    ->label('Kapasitas')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('availability')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tersedia' => 'success',
                        'penuh' => 'warning',
                        default => 'danger',
                    }),
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->placeholder('-')
                    ->searchable(),
            ])
            ->filters([])
            ->recordActions([
                DeleteAction::make()
                    ->visible(fn (Room $record): bool => $record->residents()->count() === 0),
            ])
            ->toolbarActions([]);
    }
}
