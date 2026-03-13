<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Name'),
                TextInput::make('slug')
                    ->required()
                    ->label('Slug'),
                Textarea::make('description')
                    ->label('Description'),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->label('Price'),
                Select::make('category_id')
                    ->required()
                    ->label('Category id')
                    ->options(Category::all()->pluck('name', 'id')),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->label('Stock'),
                FileUpload::make('image')
                    ->label('Image')
                    ->directory('products')
                    ->preserveFilenames()
                    ->image()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9'),
                Toggle::make('is_active')
                    ->label('Is active'),
            ]);
    }
}