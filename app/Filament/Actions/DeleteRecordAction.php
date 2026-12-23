<?php

namespace App\Filament\Actions;

use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;

class DeleteRecordAction extends DeleteAction
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->icon(Heroicon::Trash);
    }
}
