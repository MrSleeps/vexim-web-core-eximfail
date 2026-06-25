<?php

namespace VEximweb\Core\EximFail\Filament\Resources\Pages;

use VEximweb\Core\EximFail\Filament\Resources\EximFailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEximFail extends EditRecord
{
    protected static string $resource = EximFailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
