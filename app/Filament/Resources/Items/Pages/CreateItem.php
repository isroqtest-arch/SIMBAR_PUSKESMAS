<?php

namespace App\Filament\Resources\Items\Pages;

use App\Filament\Resources\Items\ItemResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;

class CreateItem extends CreateRecord
{
    protected static string $resource = ItemResource::class;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }
}
