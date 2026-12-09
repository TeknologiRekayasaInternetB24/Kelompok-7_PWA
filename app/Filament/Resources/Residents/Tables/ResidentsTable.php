<?php

namespace App\Filament\Resources\Residents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResidentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.username')
                    ->label('Nama Akun')
                    ->searchable(),
                TextColumn::make('room.room_number')
                    ->label('Kamar')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable(),
                TextColumn::make('origin_city')
                    ->label('Asal Daerah')
                    ->searchable(),
                TextColumn::make('campus')
                    ->label('Kampus')
                    ->searchable(),
                TextColumn::make('study_program')
                    ->label('Program Studi')
                    ->searchable(),
                TextColumn::make('batch_year')
                    ->label('Angkatan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('move_in_date')
                    ->label('Tgl Masuk')
                    ->date()
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('study_end_date')
                    ->label('Selesai Studi')
                    ->date()
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('move_out_date')
                    ->label('Tgl Keluar')
                    ->date()
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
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
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
