<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockWidget extends BaseWidget
{
    protected static ?int $sort = 2; 
    protected int | string | array $columnSpan = 'full'; 

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Item::where('stock', '<=', 5)->orderBy('stock', 'asc')
            )
            ->heading('⚠️ Peringatan Stok Menipis')
            ->description('Segera lakukan restock (tambah barang) untuk item di bawah ini.')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Barang')
                    ->searchable(),
                    
                // UBAH BAGIAN INI: Gunakan ViewColumn alih-alih TextColumn
                Tables\Columns\ViewColumn::make('barcode')
                    ->label('Kode Barcode')
                    ->view('filament.tables.columns.barcode-column'), // Memanggil file view yang sama dengan tabel Items
                    
                Tables\Columns\TextColumn::make('stock')
                    ->label('Sisa Stok')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state <= 3 => 'warning',
                        default => 'primary',
                    })
                    ->sortable(),
            ])
            ->paginated(false);
    }
}