<?php

namespace App\Filament\Resources\DutyTasks;

use App\Filament\Resources\DutyTasks\Pages\CreateDutyTask;
use App\Filament\Resources\DutyTasks\Pages\EditDutyTask;
use App\Filament\Resources\DutyTasks\Pages\ListDutyTasks;
use App\Filament\Resources\DutyTasks\Schemas\DutyTaskForm;
use App\Filament\Resources\DutyTasks\Tables\DutyTasksTable;
use App\Models\DutyTask;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DutyTaskResource extends Resource
{
    protected static ?string $model = DutyTask::class;

    protected static ?string $navigationLabel = 'Tugas Piket';

    protected static ?string $modelLabel = 'Tugas Piket';

    protected static ?string $pluralModelLabel = 'Tugas Piket';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function form(Schema $schema): Schema
    {
        return DutyTaskForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DutyTasksTable::configure($table);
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
            'index' => ListDutyTasks::route('/'),
            'create' => CreateDutyTask::route('/create'),
            'edit' => EditDutyTask::route('/{record}/edit'),
        ];
    }
}
