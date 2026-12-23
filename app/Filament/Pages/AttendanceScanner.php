<?php

namespace App\Filament\Pages;

use App\Models\Enrollment;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Computed;
use UnitEnum;

class AttendanceScanner extends Page
{
    protected string $view = 'filament.pages.attendance-scanner';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::QrCode;

    protected static string|UnitEnum|null $navigationGroup = 'Examination';

    protected static ?string $navigationLabel = 'Attendance Scanner';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Attendance Scanner';

    public ?array $lastScan = null;

    public string $manualRollNumber = '';

    #[Computed]
    public function todayAttendanceCount(): int
    {
        return Enrollment::query()->whereDate('attended_at', today())->count();
    }

    #[Computed]
    public function totalAttendanceCount(): int
    {
        return Enrollment::query()->whereNotNull('attended_at')->count();
    }

    public function markAttendance(string $payload): void
    {
        $rollNumber = $this->extractRollNumber($payload);

        if ($rollNumber === '') {
            $this->lastScan = [
                'status' => 'danger',
                'title' => 'Invalid QR code',
                'message' => 'The scanned code does not contain a roll number.',
            ];

            Notification::make()
                ->title('Invalid QR code')
                ->body('The scanned code does not contain a roll number.')
                ->danger()
                ->send();

            return;
        }

        $enrollment = Enrollment::query()
            ->with(['user', 'exam'])
            ->where('roll_number', $rollNumber)
            ->first();

        if (! $enrollment) {
            $this->lastScan = [
                'status' => 'danger',
                'title' => 'Candidate not found',
                'roll_number' => $rollNumber,
                'message' => 'No enrollment exists for roll number '.$rollNumber.'.',
            ];

            Notification::make()
                ->title('Candidate not found')
                ->body('No enrollment exists for roll number '.$rollNumber.'.')
                ->danger()
                ->send();

            return;
        }

        if ($enrollment->hasAttended()) {
            $this->lastScan = [
                'status' => 'warning',
                'title' => 'Already marked present',
                'roll_number' => $enrollment->roll_number,
                'name' => $enrollment->user?->name,
                'exam' => $enrollment->exam?->name,
                'message' => 'Attendance was already recorded on '.$enrollment->attended_at?->format('d M Y, h:i A').'.',
            ];

            Notification::make()
                ->title('Already marked present')
                ->body($enrollment->user?->name.' ('.$enrollment->roll_number.') already checked in.')
                ->warning()
                ->send();

            return;
        }

        $enrollment->update([
            'attended_at' => now(),
            'attendance_marked_by' => auth()->id(),
        ]);

        $this->lastScan = [
            'status' => 'success',
            'title' => 'Attendance recorded',
            'roll_number' => $enrollment->roll_number,
            'name' => $enrollment->user?->name,
            'exam' => $enrollment->exam?->name,
            'message' => 'Attendance recorded at '.$enrollment->attended_at?->format('d M Y, h:i A').'.',
        ];

        Notification::make()
            ->title('Attendance recorded')
            ->body($enrollment->user?->name.' ('.$enrollment->roll_number.') marked present.')
            ->success()
            ->send();
    }

    public function markManualAttendance(): void
    {
        $this->validate([
            'manualRollNumber' => ['required', 'string', 'max:20'],
        ]);

        $this->markAttendance($this->manualRollNumber);
        $this->manualRollNumber = '';
    }

    public function clearScan(): void
    {
        $this->lastScan = null;
    }

    protected function extractRollNumber(string $payload): string
    {
        $payload = trim($payload);

        if (preg_match('/([A-Za-z]{1,10}-\d{4,})/', $payload, $matches)) {
            return strtoupper($matches[1]);
        }

        return strtoupper($payload);
    }
}
