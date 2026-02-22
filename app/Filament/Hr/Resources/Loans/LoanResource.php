<?php

namespace App\Filament\Hr\Resources\Loans;

use App\Filament\Hr\Resources\Loans\Pages\CreateLoan;
use App\Filament\Hr\Resources\Loans\Pages\EditLoan;
use App\Filament\Hr\Resources\Loans\Pages\ListLoans;
use App\Filament\Hr\Resources\Loans\Schemas\LoanForm;
use App\Filament\Hr\Resources\Loans\Tables\LoansTable;
use App\Models\Loan;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LoanResource extends Resource
{
    protected static ?string $model = Loan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CurrencyBangladeshi;
    protected static string|UnitEnum|null $navigationGroup = 'HR';
     protected static ? int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'Loans and Advances';

    public static function form(Schema $schema): Schema
    {
        return LoanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LoansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLoans::route('/'),
            'create' => CreateLoan::route('/create'),
            'edit' => EditLoan::route('/{record}/edit'),
        ];
    }
}
