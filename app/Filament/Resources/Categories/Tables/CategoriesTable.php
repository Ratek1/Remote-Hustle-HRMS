<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\ImageColumn;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Category title
                TextColumn::make('title')
                    ->label('Title')
                    ->sortable()
                    ->searchable(),

                // Slug
                TextColumn::make('slug')
                    ->label('Slug')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Active status
                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                // Thumbnail
                ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->circular()
                    ->square()
                    ->size(50),
            ])
            ->filters([
                // You can add filters here if needed
            ])
            ->actions([
                EditAction::make(), // Row-level edit action
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(), // Bulk delete action
                ]),
            ]);
    }
}