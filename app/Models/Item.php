<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    protected $guarded = [];

    protected static function booted()
    {
        // Event 'creating' akan dijalankan secara otomatis TEPAT SEBELUM data baru disimpan ke database
        static::creating(function ($item) {
            
            // Cek apakah kolom barcode kosong (artinya user tidak menggunakan alat scan)
            if (empty($item->barcode)) {
                
                // Buatkan kode barcode otomatis. 
                // Contoh format: INV- ditambah 8 karakter acak (huruf/angka)
                $item->barcode = 'INV-' . strtoupper(Str::random(8));
            }
            
        });
    }
}
