<?php

namespace App\Filament\Hr\Resources\Payrolls\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class PayrollsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.first_name')->label('Employee'),
                TextColumn::make('basic_salary')->money('ZMW'),
                TextColumn::make('allowances')->money('ZMW'),
                TextColumn::make('deductions')->money('ZMW'),
                TextColumn::make('net_salary')->money('ZMW'),
                TextColumn::make('pay_date')->date(),
                TextColumn::make('created_at')->dateTime(),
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