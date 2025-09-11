<?php

namespace App\Filament\Resources\Stocks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('Nama Barang')
                    ->required(),
                Textarea::make('Deskripsi Barang')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
