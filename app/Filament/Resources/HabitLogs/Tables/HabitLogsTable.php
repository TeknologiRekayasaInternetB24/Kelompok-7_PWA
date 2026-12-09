<?php

namespace App\Filament\Resources\HabitLogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HabitLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('log_date', 'desc')
            ->columns([
                TextColumn::make('log_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('resident.full_name')
                    ->label('Penghuni')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('habit.name')
                    ->label('Amalan')
                    ->searchable(),
                TextColumn::make('value')
                    ->label('Nilai')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_done')
                    ->label('Tercapai')
                    ->boolean(),
                TextColumn::make('note')
                    ->label('Catatan')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('submitted_at')
                    ->label('Waktu Simpan')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
