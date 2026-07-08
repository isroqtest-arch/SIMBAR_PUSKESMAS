<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('barcode')
                    ->label('Kode Barcode (Scan di sini)')
                    ->nullable()
                    ->helperText('Gunakan alat scanner untuk mengisi otomatis, atau kosongkan jika ingin digenerate oleh sistem.')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->autofocus()
                    ->extraInputAttributes([
                        'x-on:keydown.enter.prevent' => '$el.blur()', 
                    ])
                    ->columnSpanFull(), // Memaksa input melebar 100%
                    
                TextInput::make('name')
                    ->label('Nama Barang')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(), // Memaksa input melebar 100%
                    
                TextInput::make('stock')
                    ->label('Stok Awal')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->columnSpanFull(), // Memaksa input melebar 100%
                    
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Obat-obatan' => 'Obat-obatan',
                        'Alat Medis' => 'Alat Medis',
                        'Bahan Habis Pakai (BHP)' => 'Bahan Habis Pakai (BHP)',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->searchable()
                    ->nullable()
                    ->columnSpanFull(), // Memaksa input melebar 100%
            ]);
    }
}
