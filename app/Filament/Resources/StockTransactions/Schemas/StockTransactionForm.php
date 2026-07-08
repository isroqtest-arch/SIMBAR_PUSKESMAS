<?php

namespace App\Filament\Resources\StockTransactions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;

class StockTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('item_id')
                    ->relationship('item', 'name') // Mengambil data dari relasi model
                    ->label('Pilih Barang')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),
                
                Select::make('supplier_id')
                    ->relationship('supplier', 'name')
                    ->label('Pemasok / Supplier (Khusus Barang Masuk)')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->columnSpanFull(),

                Select::make('type')
                    ->label('Jenis Transaksi')
                    ->options([
                        'in' => 'Barang Masuk (In)',
                        'out' => 'Barang Keluar (Out)',
                    ])
                    ->required(),

                TextInput::make('quantity')
                    ->label('Jumlah')
                    ->numeric()
                    ->required()
                    ->minValue(1),

                DatePicker::make('transaction_date')
                    ->label('Tanggal Transaksi')
                    ->default(now()) // Otomatis terisi tanggal hari ini
                    ->required(),

                TextInput::make('reference_number')
                    ->label('Nomor Referensi (Opsional)')
                    ->maxLength(255),

                Textarea::make('notes')
                    ->label('Catatan Tambahan')
                    ->columnSpanFull(),
                    
                // Menyimpan ID user yang sedang login secara diam-diam
                Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
            ]);
    }
}
