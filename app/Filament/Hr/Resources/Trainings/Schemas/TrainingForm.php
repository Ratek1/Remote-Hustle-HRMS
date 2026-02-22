<?php
namespace App\Filament\Hr\Resources\Trainings\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class TrainingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('employee_id')
                    ->label('Employee')
                    ->options(Employee::all()->pluck('first_name', 'id')->toArray())
                    ->required()
                    ->searchable(),

                TextInput::make('program_name')
                    ->label('Training Program')
                    ->required(),

                TextInput::make('skill')
                    ->label('Skill Gained / Category')
                    ->nullable(),

                DatePicker::make('training_date')
                    ->label('Training Date')
                    ->required(),

                Select::make('status')
                    ->label('Completion Status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                    ])
                    ->default('pending')
                    ->required(),

                RichEditor::make('remarks')
                    ->label('Remarks')
                    ->nullable()
                    ->placeholder('Any additional notes...'),
            ]);
    }
}