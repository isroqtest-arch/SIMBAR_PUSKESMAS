<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    protected $guarded = [];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Fungsi otomatisasi perhitungan stok barang
    protected static function booted()
    {
        // 1. Dijalankan SETELAH transaksi baru berhasil disimpan
        static::created(function ($transaction) {
            $item = $transaction->item;
            if ($transaction->type === 'in') {
                $item->increment('stock', $transaction->quantity);
            } else {
                $item->decrement('stock', $transaction->quantity);
            }
        });

        // 2. Dijalankan SETELAH transaksi dihapus (Membatalkan efek ke stok)
        static::deleted(function ($transaction) {
            $item = $transaction->item;
            if ($transaction->type === 'in') {
                $item->decrement('stock', $transaction->quantity); // Batal masuk = kurangi stok
            } else {
                $item->increment('stock', $transaction->quantity); // Batal keluar = tambah stok
            }
        });

        // 3. Dijalankan SETELAH data transaksi diedit
        static::updated(function ($transaction) {
            $item = $transaction->item;

            // Tarik kembali (revert) stok berdasarkan data lama sebelum diedit
            $oldType = $transaction->getOriginal('type');
            $oldQty = $transaction->getOriginal('quantity');

            if ($oldType === 'in') {
                $item->decrement('stock', $oldQty);
            } else {
                $item->increment('stock', $oldQty);
            }

            // Terapkan perhitungan stok berdasarkan data yang baru saja diedit
            if ($transaction->type === 'in') {
                $item->increment('stock', $transaction->quantity);
            } else {
                $item->decrement('stock', $transaction->quantity);
            }
        });
    }
}