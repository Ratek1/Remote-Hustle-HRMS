<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Title
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', \Str::slug($state))),

                // Slug
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255),

                // Description
                RichEditor::make('description')
                    ->label('Description')
                    ->required(),

                // Thumbnail (images only)
                FileUpload::make('thumbnail')
                    ->label('Thumbnail')
                    ->image()
                    ->required(),

                // Status
                Toggle::make('is_active')
                    ->label('Active')
                    ->required()
                    ->default(true),

                // Created By (hidden, set programmatically)
                TextInput::make('created_by')
                    ->hidden()
                    ->default(auth()->id()),

                // Optional SEO fields
                TextInput::make('canonical_url')
                    ->label('Canonical URL')
                    ->url()
                    ->nullable(),

                TextInput::make('meta_title')
                    ->label('Meta Title')
                    ->maxLength(255)
                    ->nullable(),

                TextInput::make('meta_description')
                    ->label('Meta Description')
                    ->maxLength(255)
                    ->nullable(),
            ]);
    }
}