<?php

namespace App\Filament\Resources\DutySchedules;

use App\Filament\Resources\DutySchedules\Pages\CreateDutySchedule;
use App\Filament\Resources\DutySchedules\Pages\EditDutySchedule;
use App\Filament\Resources\DutySchedules\Pages\ListDutySchedules;
use App\Filament\Resources\DutySchedules\Schemas\DutyScheduleForm;
use App\Filament\Resources\DutySchedules\Tables\DutySchedulesTable;
use App\Models\DutySchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DutyScheduleResource extends Resource
{
    protected static ?string $model = DutySchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDutySchedules::route('/'),
            'create' => CreateDutySchedule::route('/create'),
            'edit' => EditDutySchedule::route('/{record}/edit'),
        ];
    }
}
