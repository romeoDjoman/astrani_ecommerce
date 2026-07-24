<?php

namespace App\Filament\Resources\CategorieResource\Pages;

use App\Filament\Resources\CategorieResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCategorie extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = CategorieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\LocaleSwitcher::make(),
        ];
    }
}
