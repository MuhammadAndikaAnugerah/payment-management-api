<?php

namespace App\Filament\Resources\PaymentMethods\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Payment Method Name'),
                FileUpload::make('image')
                    ->label('Payment Method Image')
                    ->directory('payment-methods')
                    ->preserveFilenames()
                    ->image()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9'),
            ]);
    }
}
