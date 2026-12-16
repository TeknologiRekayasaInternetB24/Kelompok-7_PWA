<?php

namespace App\Filament\Resources\DutySchedules\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DutySchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('duty_date', 'desc')
            ->columns([
                TextColumn::make('duty_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('resident.full_name')
                    ->label('Penghuni')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('resident.room.room_number')
                    ->label('Kamar')
                    ->placeholder('-'),
                TextColumn::make('task.name')
                    ->label('Tugas Piket')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'terlewat' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('verification_label')
                    ->label('Verifikasi SPV')
                    ->state(fn ($record): string => $record->verificationLabel())
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Disetujui' => 'success',
                        'Ditolak', 'Terlewat' => 'danger',
                        'Menunggu Verifikasi' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('completed_at')
                    ->label('Waktu Lapor')
                    ->dateTime()
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
