<?php

namespace App\Filament\Resources\Suppliers\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class SupplierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Supplier / Perusahaan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('contact_person')
                    ->label('Nama Kontak (PIC)')
                    ->maxLength(255)
                    ->nullable(),
                TextInput::make('phone')
                    ->label('Nomor Telepon/WhatsApp')
                    ->tel() 
                    ->maxLength(255)
                    ->nullable(),
                Textarea::make('address')
                    ->label('Alamat Lengkap')
                    ->columnSpanFull() 
                    ->nullable(),
            ]);
    }
}
