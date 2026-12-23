<?php

namespace App\Filament\Resources\AdmitCards\Pages;

use App\Filament\Resources\AdmitCards\AdmitCardResource;
use App\Models\Enrollment;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewAdmitCard extends ViewRecord
{
    protected static string $resource = AdmitCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadAdmitCard')
                ->label('Download Admit Card (PDF)')
                ->icon(Heroicon::DocumentArrowDown)
                ->color('success')
                ->url(fn (): string => route('admit.card.download', $this->record))
                ->openUrlInNewTab(),
            Action::make('markAttendance')
                ->label('Mark Attendance')
                ->icon(Heroicon::CheckBadge)
                ->color('primary')
                ->requiresConfirmation()
                ->visible(fn (): bool => ! $this->record->hasAttended())
                ->action(function (): void {
                    /** @var Enrollment $enrollment */
                    $enrollment = $this->record;

                    $enrollment->update([
                        'attended_at' => now(),
                        'attendance_marked_by' => auth()->id(),
                    ]);

                    Notification::make()
                        ->title('Attendance recorded')
                        ->body('Attendance marked for '.$enrollment->user?->name.' ('.$enrollment->roll_number.').')
                        ->success()
                        ->send();
                }),
            Action::make('resetAttendance')
                ->label('Reset Attendance')
                ->icon(Heroicon::ArrowUturnLeft)
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (): bool => $this->record->hasAttended())
                ->action(function (): void {
                    /** @var Enrollment $enrollment */
                    $enrollment = $this->record;

                    $enrollment->update([
                        'attended_at' => null,
                        'attendance_marked_by' => null,
                    ]);

                    Notification::make()
                        ->title('Attendance cleared')
                        ->body('Attendance was cleared for '.$enrollment->user?->name.' ('.$enrollment->roll_number.').')
                        ->warning()
                        ->send();
                }),
        ];
    }
}
