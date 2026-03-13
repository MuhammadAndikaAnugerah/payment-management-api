<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Expense Name'),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->label('Amount'),
                DatePicker::make('date_expense')
                    ->required()
                    ->label('Expense Date'),
                Textarea::make('note')
                    ->required()
                    ->columnSpanFull()
                    ->label('Note'),
            ]);
    }
}
