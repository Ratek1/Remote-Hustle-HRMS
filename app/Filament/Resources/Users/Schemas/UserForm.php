<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone_number')->label('Phone Number')->tel()->required(),
                TextInput::make('nrc')->label('NRC')->required(),
                FileUpload::make('photo')
                    ->label('Photo')
                    ->image()
                     ->imageHeight(50)
                     ->square()
                    ->required(),
                TextInput::make('job_title')->required(),
                Select::make('employee_type')
                    ->label('Employee Type')
                    ->options([
                        'full-time' => 'Full-time',
                        'contract' => 'Contract',
                    ])
                    ->required(),
                DateTimePicker::make('email_verified_at'),

                // Password field
                TextInput::make('password')
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof \App\Filament\Resources\Users\Pages\CreateUser)
                    ->dehydrateStateUsing(fn ($state) => $state ? bcrypt($state) : null)
                    ->mutateDehydratedStateUsing(function ($state, $component, $record) {
                        // Keep existing password if left empty
                        return $state ?: $record?->password;
                    })
                    ->hint('Leave empty on edit to keep current password'),

                // Roles multi-select
                Select::make('roles')
                    ->label('Roles')
                    ->multiple()
                    ->options(fn () => Role::pluck('name', 'name')->toArray())
                    ->afterStateHydrated(function ($component, $state, $record) {
                        if ($record) {
                            $component->state($record->roles->pluck('name')->toArray());
                        }
                    })
                    ->saveRelationshipsUsing(function ($state, $record) {
                        // Keep the logged-in user's own roles safe
                        if (auth()->id() === $record->id && !in_array('Chief Admin', $state)) {
                            // Always keep Chief Admin role for yourself
                            $state[] = 'Chief Admin';
                        }
                        $record->syncRoles($state);
                    }),

                Toggle::make('is_active')->required(),
            ]);
    }
}