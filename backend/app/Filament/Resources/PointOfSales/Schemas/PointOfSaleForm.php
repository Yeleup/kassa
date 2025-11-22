<?php

namespace App\Filament\Resources\PointOfSales\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PointOfSaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // name and address
                TextInput::make('name')->required(),
                TextInput::make('address'),
            ]);
    }
}
