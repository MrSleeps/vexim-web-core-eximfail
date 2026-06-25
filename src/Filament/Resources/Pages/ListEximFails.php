<?php

namespace VEximweb\Core\EximFail\Filament\Resources\Pages;

use VEximweb\Core\EximFail\Filament\Resources\EximFailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEximFails extends ListRecords
{
    protected static string $resource = EximFailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
