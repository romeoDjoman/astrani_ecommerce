<?php

namespace App\Filament\Resources\SousCategorieResource\Pages;

use App\Filament\Resources\SousCategorieResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSousCategories extends ListRecords
{
    use ListRecords\Concerns\Translatable;

    protected static string $resource = SousCategorieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\LocaleSwitcher::make(),
            Actions\CreateAction::make(),
        ];
    }
}
