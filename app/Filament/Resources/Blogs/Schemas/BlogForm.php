<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn($state, $set) => $set('slug', \Str::slug($state))),

                TextInput::make('slug')->required(),

                RichEditor::make('excerpt')
                    ->required()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('blog_attachments'),

                RichEditor::make('description')
                    ->required()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('blog_attachments'),

                FileUpload::make('thumbnail')
                    ->required()
                    ->image()
                    ->directory('blogs'),

                FileUpload::make('featured_image')
                    ->required()
                    ->image()
                    ->directory('blogs'),

                TextInput::make('meta_title')->required(),
                TextInput::make('meta_description')->required(),

                Select::make('categories')
                    ->relationship('categories', 'title')
                    ->multiple()
                     ->searchable() 
                    ->required(),

                TextInput::make('video_url')->nullable(),
                TextInput::make('location')->nullable(),

                Select::make('status')
                    ->options(['draft'=>'Draft','published'=>'Published'])
                    ->required(),

                    Toggle::make('is_active')
                    ->label('Active')
                    ->required()
                    ->default(true),

                Checkbox::make('is_featured')->label('Featured?'),

                TextInput::make('reading_time')->numeric()->required(),

                TextInput::make('view_count')->numeric()->default(0),

                DateTimePicker::make('published_at')->required(),
            ]);
    }
}