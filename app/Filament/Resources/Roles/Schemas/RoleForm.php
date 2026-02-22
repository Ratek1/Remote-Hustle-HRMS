<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),

                TextInput::make('guard_name')
                    ->required(),

                // Permissions multi-select picklist
                Select::make('permissions')
                    ->label('Permissions')
                    ->multiple()
                    ->options(fn () => Permission::pluck('name', 'name')->toArray())
                    ->afterStateHydrated(function ($component, $state, $record) {
                        // Pre-select existing permissions when editing
                        if ($record) {
                            $component->state($record->permissions->pluck('name')->toArray());
                        }
                    })
                    ->saveRelationshipsUsing(function ($state, $record) {
                        // Automatically assign all permissions to Chief Admin
                        if ($record->name === 'Chief Admin') {
                            $record->syncPermissions(Permission::pluck('name')->toArray());
                        } else {
                            $record->syncPermissions($state);
                        }
                    }),
            ]);
    }
}