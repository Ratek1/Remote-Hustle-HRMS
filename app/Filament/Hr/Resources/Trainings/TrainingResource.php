<?php

namespace App\Filament\Hr\Resources\Trainings;

use App\Filament\Hr\Resources\Trainings\Pages\CreateTraining;
use App\Filament\Hr\Resources\Trainings\Pages\EditTraining;
use App\Filament\Hr\Resources\Trainings\Pages\ListTrainings;
use App\Filament\Hr\Resources\Trainings\Schemas\TrainingForm;
use App\Filament\Hr\Resources\Trainings\Tables\TrainingsTable;
use App\Models\Training;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TrainingResource extends Resource
{
    protected static ?string $model = Training::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;
    protected static string|UnitEnum|null $navigationGroup = 'HR';
     protected static ? int $navigationSort = 7;

    protected static ?string $recordTitleAttribute = 'Training and Development';

    public static function form(Schema $schema): Schema
    {
        return TrainingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrainingsTable::configure($table);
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
            'index' => ListTrainings::route('/'),
            'create' => CreateTraining::route('/create'),
            'edit' => EditTraining::route('/{record}/edit'),
        ];
    }
}
