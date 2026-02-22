<?php

namespace App\Filament\Hr\Resources\Payrolls\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PayrollForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('employee_id')
                ->label('Employee')
                ->options(Employee::query()->pluck('first_name', 'id'))
                ->searchable()
                ->required(),

            TextInput::make('basic_salary')
                ->label('Basic Salary')
                ->numeric()
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $net = ($get('basic_salary') ?? 0)
                         + ($get('allowances') ?? 0)
                         - ($get('deductions') ?? 0);

                    $set('net_salary', $net);
                }),

            TextInput::make('allowances')
                ->label('Allowances')
                ->numeric()
                ->default(0)
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $net = ($get('basic_salary') ?? 0)
                         + ($get('allowances') ?? 0)
                         - ($get('deductions') ?? 0);

                    $set('net_salary', $net);
                }),

            TextInput::make('deductions')
                ->label('Deductions')
                ->numeric()
                ->default(0)
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $net = ($get('basic_salary') ?? 0)
                         + ($get('allowances') ?? 0)
                         - ($get('deductions') ?? 0);

                    $set('net_salary', $net);
                }),

            TextInput::make('net_salary')
                ->label('Net Salary')
                ->numeric()
                ->disabled()
                ->dehydrated(), // ✅ ensures it saves to DB

            DatePicker::make('pay_date')
                ->label('Pay Date')
                ->required(),
        ]);
    }
}