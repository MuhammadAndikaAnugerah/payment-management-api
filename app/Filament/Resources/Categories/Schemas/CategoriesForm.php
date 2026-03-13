<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoriesForm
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
                Toggle::make('is_active')
                    ->label('Is active'),
                FileUpload::make('image')
                    ->label('Image')
                    ->directory('categories')
                    ->preserveFilenames()
                    ->image()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9'),
            ]);
    }
}
