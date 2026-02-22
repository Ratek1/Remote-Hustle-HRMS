<?php

namespace App\Filament\Hr\Resources\Departments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Department Name')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Description')
                    ->columnSpanFull(),

                // ✅ Proper relationship with first + last name
                Select::make('manager_id')
                    ->label('Manager')
                    ->relationship('manager', 'first_name') // relationship method on Department model
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name}")
                    ->searchable()
                    ->placeholder('Select Department Manager')
                    ->nullable(),
            ]);
    }
}