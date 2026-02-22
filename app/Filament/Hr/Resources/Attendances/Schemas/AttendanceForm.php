<?php
namespace App\Filament\Hr\Resources\Attendances\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->label('Employee')
                    ->relationship('employee', 'first_name') // assumes Employee model relation
                    ->required(),

                DatePicker::make('date')
                    ->label('Date')
                    ->required(),

                TimePicker::make('time_in')
                    ->label('Time In')
                    ->required(),

                TimePicker::make('time_out')
                    ->label('Time Out'),

                TextInput::make('hours_worked')
                    ->label('Hours Worked')
                    ->disabled(), // can calculate via model mutator
            ]);
    }
}