<?php

namespace App\Filament\Resources\HalfPassers\Pages;

use App\Filament\Resources\HalfPassers\HalfPasserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use RomanSulzhyk\FilamentImport\Actions\ExcelImportAction;

class ListHalfPassers extends ListRecords
{
    protected static string $resource = HalfPasserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ExcelImportAction::make()
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-trapezoid')
                ->importColumns(['examinee_no', 'name', 'type_id', 'intake_id'])
                ->validateUsing([
                    'examinee_no' => 'required|string|max:255',
                    'name' => 'required|string|max:255',
                    'type_id' => 'required|exists:types,id',
                    'intake_id' => 'required|exists:intakes,id',
                ])
                ->upsertBy('examinee_no'),
        ];
    }
}
