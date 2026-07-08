<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Item;
use App\Models\StockTransaction;
use Filament\Notifications\Notification;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class ScanInventory extends Page
{

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedQrCode;
    protected static ?string $navigationLabel = 'Scan Cepat';
    protected static ?string $title = 'Scan Barcode Barang';
    protected static ?int $navigationSort = 2; // Mengatur urutan menu

    protected string $view = 'filament.pages.scan-inventory';

    // Variabel untuk menyimpan hasil tangkapan scanner
    public string $barcode = '';

    // Fungsi yang akan dipanggil otomatis saat alat scanner menekan "Enter"
    public function processScan()
    {
        // Cegah proses jika input kosong
        if (empty($this->barcode)) {
            return;
        }

        // Cari barang berdasarkan barcode
        $item = Item::where('barcode', $this->barcode)->first();

        if (!$item) {
            // Tampilkan notifikasi error merah jika barang tidak ada
            Notification::make()
                ->title('Gagal: Barcode Tidak Dikenali')
                ->danger()
                ->send();
            
            $this->barcode = ''; // Kosongkan form untuk scan berikutnya
            return;
        }

        // Jika barang ditemukan, otomatis catat transaksi "Keluar" (Out) sebanyak 1 unit
        StockTransaction::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'type' => 'out',
            'quantity' => 1,
            'transaction_date' => now(),
            'notes' => 'Scan Cepat via Barcode',
        ]);

        // Tampilkan notifikasi sukses hijau
        Notification::make()
            ->title('Berhasil: ' . $item->name)
            ->body('Satu unit berhasil dikeluarkan. Sisa stok: ' . $item->stock)
            ->success()
            ->send();

        // Kosongkan form kembali secara otomatis agar siap untuk scan barang selanjutnya
        $this->barcode = ''; 
    }
}