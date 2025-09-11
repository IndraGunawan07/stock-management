<?php

namespace App\Filament\Resources\StockMutations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockMutationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('stock_id')
                    ->label('Barang')
                    ->searchable()
                    ->required()
                    ->relationship('stock', 'name')
                    ->preload(),
                TextInput::make('quantity_in')
                    ->label('Jumlah barang masuk')
                    ->required()
                    ->numeric(),
                TextInput::make('quantity_out')
                    ->label('Jumlah barang keluar')
                    ->required()
                    ->numeric(),
            ]);
    }
}
