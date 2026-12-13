<?php

namespace App\Filament\Resources\Enrollments\Pages;

use App\Filament\Resources\Enrollments\EnrollmentResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewEnrollment extends ViewRecord
{
    protected static string $resource = EnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadAdmitCard')
                ->label('Download Admit Card (PDF)')
                ->icon(Heroicon::DocumentArrowDown)
                ->color('success')
                ->url(fn (): string => route('admit.card.download', $this->record))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }
}
