<?php

namespace App\Filament\Resources\Items\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Illuminate\Database\Eloquent\Collection;
use Filament\Actions\BulkAction;
use Barryvdh\DomPDF\Facade\Pdf;

class ItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),
                    
                
                ViewColumn::make('barcode')
                    ->label('Kode Barcode')
                    ->view('filament.tables.columns.barcode-column')
                    ->searchable(),
                    
                TextColumn::make('stock')
                    ->label('Stok')
                    ->numeric()
                    ->sortable(),
                    
                TextColumn::make('category')
                    ->label('Kategori')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('cetak_barcode')
                        ->label('Cetak Barcode (PDF)')
                        ->icon('heroicon-o-printer')
                        ->color('success')
                        ->action(function (Collection $records) {
                            // Render tampilan PDF dengan data barang yang dipilih
                            $pdf = Pdf::loadView('pdf.barcodes', ['records' => $records]);
                            
                            // Kembalikan sebagai file download
                            return response()->streamDownload(function () use ($pdf) {
                                echo $pdf->output();
                            }, 'label-barcode-barang.pdf');
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}
