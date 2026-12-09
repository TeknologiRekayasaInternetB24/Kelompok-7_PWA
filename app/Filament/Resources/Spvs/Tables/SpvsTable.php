<?php

namespace App\Filament\Resources\Spvs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SpvsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Nama Pengurus')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.username')
                    ->label('Akun User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('password')
                    ->label('Password')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? '••••••••' : 'Belum diatur'),
                TextColumn::make('position')
                    ->label('Jabatan')
                    ->placeholder('-')
                    ->searchable(),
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
            ->filters([
                //
            ])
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
