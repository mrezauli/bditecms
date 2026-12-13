<?php

namespace App\Filament\Resources\AdmitCards\Tables;

use App\Models\Enrollment;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AdmitCardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('roll_number')
                    ->label('Roll Number')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),
                TextColumn::make('user.name')
                    ->label('Candidate')
                    ->description(fn (Enrollment $record): ?string => $record->user?->email)
                    ->searchable(),
                TextColumn::make('exam.acronym')
                    ->label('Exam')
                    ->sortable(),
                TextColumn::make('intake.name')
                    ->label('Intake')
                    ->placeholder('—'),
                TextColumn::make('site.name')
                    ->label('Venue')
                    ->placeholder('—'),
                TextColumn::make('payment.status')
                    ->label('Payment')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Complete' => 'success',
                        'Pending' => 'warning',
                        'Failed' => 'danger',
                        'Canceled' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('attended_at')
                    ->label('Attendance')
                    ->since()
                    ->placeholder('Not attended')
                    ->badge()
                    ->color(fn ($state): string => $state ? 'success' : 'gray'),
                TextColumn::make('attendanceMarkedBy.name')
                    ->label('Marked By')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('attended_at')
                    ->label('Attendance')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereNotNull('attended_at'),
                        false: fn (Builder $query): Builder => $query->whereNull('attended_at'),
                        blank: fn (Builder $query): Builder => $query,
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('downloadAdmitCard')
                    ->label('Download PDF')
                    ->icon(Heroicon::DocumentArrowDown)
                    ->color('success')
                    ->url(fn (Enrollment $record): string => route('admit.card.download', $record))
                    ->openUrlInNewTab(),
                Action::make('markAttendance')
                    ->label('Mark Attendance')
                    ->icon(Heroicon::CheckBadge)
                    ->color('primary')
                    ->requiresConfirmation()
                    ->visible(fn (Enrollment $record): bool => ! $record->hasAttended())
                    ->action(function (Enrollment $record): void {
                        $record->update([
                            'attended_at' => now(),
                            'attendance_marked_by' => auth()->id(),
                        ]);

                        Notification::make()
                            ->title('Attendance recorded')
                            ->body('Attendance marked for '.$record->user?->name.' ('.$record->roll_number.').')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('roll_number', 'asc');
    }
}
