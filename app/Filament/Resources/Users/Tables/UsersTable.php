<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),

                // New fields
                TextColumn::make('phone_number')
                    ->label('Phone Number')
                    ->toggleable()
                    ->default('N/A'),

                TextColumn::make('nrc')
                    ->label('NRC')
                    ->toggleable()
                    ->default('N/A'),

                ImageColumn::make('photo')
                    ->label('passport')
                    ->square()
                    ->size(50),
                    

                TextColumn::make('job_title')
                    ->label('Job Title')
                    ->toggleable()
                    ->default('N/A'),

                TextColumn::make('employee_type')
                    ->label('Employee Type')
                    ->toggleable()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'full-time' => 'Full-time',
                        'contract' => 'Contract',
                        default => $state,
                    })
                    ->default('N/A'),

                // Existing columns
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                //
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