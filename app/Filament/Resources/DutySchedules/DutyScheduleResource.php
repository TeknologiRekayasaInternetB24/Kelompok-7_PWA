<?php

namespace App\Filament\Resources\DutySchedules;

use App\Filament\Resources\DutySchedules\Pages\ListDutySchedules;
use App\Filament\Resources\DutySchedules\Schemas\DutyScheduleForm;
use App\Filament\Resources\DutySchedules\Tables\DutySchedulesTable;
use App\Models\DutySchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DutyScheduleResource extends Resource
{
    protected static ?string $model = DutySchedule::class;

    protected static ?string $navigationLabel = 'Pantau Jadwal Piket';

    protected static ?string $modelLabel = 'Jadwal Piket';

    protected static ?string $pluralModelLabel = 'Pantau Jadwal Piket';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['resident.room', 'task']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return DutyScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DutySchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDutySchedules::route('/'),
        ];
    }
}
