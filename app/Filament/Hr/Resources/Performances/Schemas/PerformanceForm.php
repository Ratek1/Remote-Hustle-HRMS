<?php

namespace App\Filament\Hr\Resources\Performances\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PerformanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2) // fields side by side
            ->components([
                Select::make('employee_id')
                    ->label('Employee')
                    ->options(Employee::all()->pluck('first_name', 'id')->toArray())
                    ->required()
                    ->searchable(),

                DatePicker::make('review_start')
                    ->label('Review Start')
                    ->required(),

                DatePicker::make('review_end')
                    ->label('Review End')
                    ->required(),

                TextInput::make('rating')
                    ->label('Rating')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(5)
                    ->step(0.1)
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                RichEditor::make('comments')
                    ->label('Comments')
                    ->placeholder('Add performance comments or feedback...')
                    ->nullable(),
            ]);
    }
}