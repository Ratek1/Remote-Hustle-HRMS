<?php

namespace App\Filament\Hr\Resources\Loans\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;

class LoansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.first_name')->label('Employee')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('loan_amount')->label('Loan Amount'),
                TextColumn::make('repayment_period')->label('Months'),
                TextColumn::make('monthly_deduction')->label('Monthly Deduction'),
                BadgeColumn::make('approval_status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger'  => 'rejected',
                    ])
                    ->getStateUsing(fn ($record) => ucfirst($record->approval_status)),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}