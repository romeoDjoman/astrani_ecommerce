<?php

namespace App\Filament\Resources\SousCategorieResource\Pages;

use App\Filament\Resources\SousCategorieResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSousCategorie extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = SousCategorieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\LocaleSwitcher::make(),
        ];
    }
}
