<?php

namespace App\Filament\Hr\Resources\Attendances\Tables;

use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Forms\Components\DatePicker;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.first_name')
                    ->label('Employee')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('date')
                    ->label('Date')
                    ->date('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('time_in')
                    ->label('Time In')
                    ->time('H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('time_out')
                    ->label('Time Out')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('hours_worked')
                    ->label('Hours Worked')
                    ->sortable()
                    ->getStateUsing(function ($record) {
                        if ($record->time_in && $record->time_out) {
                            $in = \Carbon\Carbon::parse($record->time_in);
                            $out = \Carbon\Carbon::parse($record->time_out);
                            return round($out->diffInMinutes($in) / 60, 2);
                        }
                        return null;
                    }),
            ])
            ->filters([
                Tables\Filters\Filter::make('date_range')
                    ->label('Date Range')
                    ->form([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('to')->label('To'),
                    ])
                    ->query(function ($query, array $data) {
                        if (!empty($data['from'])) {
                            $query->where('date', '>=', $data['from']);
                        }
                        if (!empty($data['to'])) {
                            $query->where('date', '<=', $data['to']);
                        }
                    }),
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