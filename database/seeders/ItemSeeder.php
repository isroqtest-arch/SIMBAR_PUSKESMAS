<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Obat Paramex', 'stock' => 50, 'category' => 'Obat-obatan'],
            ['name' => 'Suntik Besar', 'stock' => 20, 'category' => 'Alat Medis'],
            ['name' => 'Kapas Steril', 'stock' => 100, 'category' => 'Habis Pakai'],
            ['name' => 'Masker Medis', 'stock' => 500, 'category' => 'Alat Medis'],
            ['name' => 'Hand Sanitizer', 'stock' => 30, 'category' => 'Kebersihan'],
        ];

        foreach ($items as $item) {
            Item::create([
                'name' => $item['name'],
                'stock' => $item['stock'],
                'category' => $item['category'],
                // Barcode akan otomatis ter-generate oleh boot() method di Model 
                // karena kita membiarkannya null
                'barcode' => null, 
            ]);
        }
    }
}`  