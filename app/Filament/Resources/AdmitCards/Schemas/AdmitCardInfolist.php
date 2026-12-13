<?php

namespace App\Filament\Resources\AdmitCards\Schemas;

use App\Models\Enrollment;
use App\Services\QrCodeGenerator;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AdmitCardInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Admit Card')
                    ->icon(Heroicon::Identification)
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('roll_number')
                                ->label('Roll Number')
                                ->weight('bold')
                                ->copyable(),
                            TextEntry::make('user.name')
                                ->label('Candidate'),
                            TextEntry::make('user.email')
                                ->label('Email'),
                            TextEntry::make('exam.label')
                                ->label('Exam'),
                            TextEntry::make('type.name')
                                ->label('Type')
                                ->placeholder('—'),
                            TextEntry::make('intake.name')
                                ->label('Intake')
                                ->placeholder('—'),
                            TextEntry::make('intake.exam_date')
                                ->label('Exam Date')
                                ->date('d M Y')
                                ->placeholder('—'),
                            TextEntry::make('site.name')
                                ->label('Venue')
                                ->placeholder('—'),
                            TextEntry::make('payment.status')
                                ->label('Payment Status')
                                ->badge()
                                ->color(fn (?string $state): string => match ($state) {
                                    'Complete' => 'success',
                                    'Pending' => 'warning',
                                    'Failed' => 'danger',
                                    'Canceled' => 'gray',
                                    default => 'gray',
                                }),
                        ]),
                    ]),

                Section::make('QR Code')
                    ->icon(Heroicon::QrCode)
                    ->schema([
                        ImageEntry::make('qr_code')
                            ->label('QR Code')
                            ->state(fn (Enrollment $record): string => app(QrCodeGenerator::class)->dataUri($record->ensureRollNumber()))
                            ->imageSize(180),
                        TextEntry::make('qr_hint')
                            ->hiddenLabel()
                            ->state('Candidates must present this QR code at the exam venue. The attendance team scans it to record presence.'),
                    ]),

                Section::make('Attendance')
                    ->icon(Heroicon::CalendarDays)
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('attended_at')
                                ->label('Attended At')
                                ->dateTime('d M Y, h:i A')
                                ->placeholder('Not attended'),
                            TextEntry::make('attendanceMarkedBy.name')
                                ->label('Marked By')
                                ->placeholder('—'),
                        ]),
                    ]),
            ]);
    }
}
