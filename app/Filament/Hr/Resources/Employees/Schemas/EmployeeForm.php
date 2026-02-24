<?php

namespace App\Filament\Hr\Resources\Employees\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required()
                    ->maxLength(50),
                    

                TextInput::make('last_name')
                    ->required()
                    ->maxLength(50),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(100),

                TextInput::make('phone')
                    ->label('Phone')
                    ->required()
                    ->tel(),

                // ✅ Proper department relationship
                Select::make('department_id')
                    ->label('Department')
                    ->relationship('department', 'name')
                    ->searchable()
                    ->nullable(),

                TextInput::make('job_title')
                    ->label('Job Title')
                    ->required()
                    ->maxLength(100),

                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'on_leave' => 'On Leave',
                        'resigned' => 'Resigned',
                        'terminated' => 'Terminated',
                    ])
                    ->default('active')
                    ->required(),

                RichEditor::make('employment_history')
                    ->label('Employment History'),

                FileUpload::make('id_card')
                    ->label('ID Card'),
            ]);
    }
}