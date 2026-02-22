<?php

namespace App\Filament\Hr\Resources\Loans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Employee;

class LoanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('employee_id')
                ->label('Employee')
                ->options(Employee::all()->pluck('first_name', 'id'))
                ->required(),

            TextInput::make('loan_amount')
                ->label('Loan Amount')
                ->required(),

            TextInput::make('repayment_period')
                ->label('Repayment Period (Months)')
                ->required(),

            TextInput::make('monthly_deduction')
                ->label('Monthly Deduction')
                ->required(),

            Select::make('approval_status')
                ->label('Approval Status')
                ->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                ])
                ->default('pending')
                ->required(),
        ]);
    }
}