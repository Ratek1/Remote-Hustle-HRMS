<?php

namespace App\Filament\Hr\Resources\Leaves;

use App\Filament\Hr\Resources\Leaves\Pages\CreateLeave;
use App\Filament\Hr\Resources\Leaves\Pages\EditLeave;
use App\Filament\Hr\Resources\Leaves\Pages\ListLeaves;
use App\Filament\Hr\Resources\Leaves\Schemas\LeaveForm;
use App\Filament\Hr\Resources\Leaves\Tables\LeavesTable;
use App\Models\Leave;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LeaveResource extends Resource
{
    protected static ?string $model = Leave::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CalendarDateRange;
    protected static string|UnitEnum|null $navigationGroup = 'HR';
     protected static ? int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'Leave Requests';

    public static function form(Schema $schema): Schema
    {
        return LeaveForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LeavesTable::configure($table);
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
            'index' => ListLeaves::route('/'),
            'create' => CreateLeave::route('/create'),
            'edit' => EditLeave::route('/{record}/edit'),
        ];
    }
}
