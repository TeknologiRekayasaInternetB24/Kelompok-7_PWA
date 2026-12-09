<?php

namespace App\Filament\Resources\Spvs;

use App\Filament\Resources\Spvs\Pages\CreateSpv;
use App\Filament\Resources\Spvs\Pages\EditSpv;
use App\Filament\Resources\Spvs\Pages\ListSpvs;
use App\Filament\Resources\Spvs\Schemas\SpvForm;
use App\Filament\Resources\Spvs\Tables\SpvsTable;
use App\Models\Spv;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SpvResource extends Resource
{
    protected static ?string $model = Spv::class;

    protected static ?string $navigationLabel = 'SPV';

    protected static ?string $modelLabel = 'SPV';

    protected static ?string $pluralModelLabel = 'SPV';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        return SpvForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpvsTable::configure($table);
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
            'index' => ListSpvs::route('/'),
            'create' => CreateSpv::route('/create'),
            'edit' => EditSpv::route('/{record}/edit'),
        ];
    }
}
