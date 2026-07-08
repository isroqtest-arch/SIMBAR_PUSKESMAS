<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\StockTransaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class StatsOverview extends BaseWidget
{
    // Mengatur urutan tampilan paling atas
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Mendapatkan bulan dan tahun saat ini
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Menghitung total varian barang
        $itemsCount = Item::count();
        
        // Menghitung total qty barang masuk bulan ini
        $inThisMonth = StockTransaction::where('type', 'in')
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear)
            ->sum('quantity');

        // Menghitung total qty barang keluar bulan ini
        $outThisMonth = StockTransaction::where('type', 'out')
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear)
            ->sum('quantity');

        return [
            Stat::make('Total Varian Barang', $itemsCount)
                ->description('Seluruh barang terdaftar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),
                
            Stat::make('Barang Masuk (Bulan Ini)', $inThisMonth)
                ->description('Total unit ditambahkan')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
                
            Stat::make('Barang Keluar (Bulan Ini)', $outThisMonth)
                ->description('Total unit dikeluarkan')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
        ];
    }
}