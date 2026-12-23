<?php

namespace App\Filament\Resources\AdmitCards\Pages;

use App\Filament\Resources\AdmitCards\AdmitCardResource;
use Filament\Resources\Pages\ListRecords;

class ListAdmitCards extends ListRecords
{
    protected static string $resource = AdmitCardResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
