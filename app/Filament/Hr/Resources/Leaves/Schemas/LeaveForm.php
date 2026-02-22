<?php

namespace App\Filament\Hr\Resources\Leaves\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class LeaveForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2) // 2-column layout
            ->components([
                Select::make('employee_id')
                    ->label('Employee')
                    ->options(Employee::all()->pluck('first_name', 'id')->toArray())
                    ->required()
                    ->searchable()
                    ->columnSpan(6), // half width

                TextInput::make('leave_type')
                    ->label('Leave Type')
                    ->placeholder('e.g., Annual, Sick, Casual, Maternity, Paternity')
                    ->required()
                    ->columnSpan(6), // half width

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required()
                    ->columnSpan(6), // half width

                DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->columnSpan(6), // half width

                DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->columnSpan(6), // half width

                TextInput::make('duration_value')
                    ->label('Duration')
                    ->numeric()
                    ->required()
                    ->columnSpan(3), // quarter width

                Select::make('duration_unit')
                    ->label('Unit')
                    ->options([
                        'days' => 'Days',
                        'weeks' => 'Weeks',
                        'months' => 'Months',
                    ])
                    ->default('days')
                    ->required()
                    ->columnSpan(3), // quarter width

                RichEditor::make('notes')
                    ->label('Notes')
                    ->placeholder('Add any additional information or explanation here...')
                    ->nullable()
                    ->columnSpan(12), // full width
            ]);
    }
}