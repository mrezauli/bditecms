<?php

use App\Enums\RoleEnum;
use App\Filament\Pages\AttendanceScanner;
use App\Filament\Resources\AdmitCards\Pages\ListAdmitCards;
use App\Filament\Resources\AdmitCards\Pages\ViewAdmitCard;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel('super-admin');

    $this->actingAs(User::factory()->create([
        'email_verified_at' => now(),
        'role' => RoleEnum::SuperAdmin,
    ]));
});

function seedAdmitCardRecord(): Enrollment
{
    $user = User::factory()->create([
        'name' => 'Admit Card Candidate',
        'email_verified_at' => now(),
    ]);

    Profile::factory()->create(['user_id' => $user->id]);

    $enrollment = Enrollment::factory()->create(['user_id' => $user->id]);

    Payment::create([
        'enrollment_id' => $enrollment->id,
        'user_id' => $user->id,
        'amount' => 500.00,
        'transaction_id' => 'TXN'.fake()->unique()->numerify('########'),
        'status' => 'Complete',
        'currency' => 'BDT',
    ]);

    return $enrollment->refresh();
}

test('admit cards list shows the roll number and candidate', function () {
    $enrollment = seedAdmitCardRecord();

    Livewire::test(ListAdmitCards::class)
        ->assertOk()
        ->assertSee($enrollment->roll_number)
        ->assertSee($enrollment->user->name);
});

test('admit card view shows candidate, roll number and qr code', function () {
    $enrollment = seedAdmitCardRecord();

    $html = Livewire::test(ViewAdmitCard::class, ['record' => $enrollment->id])
        ->assertOk()
        ->assertSee($enrollment->roll_number)
        ->assertSee($enrollment->user->name)
        ->assertSee('QR Code')
        ->html();

    expect($html)->toContain('data:image/png;base64');
});

test('admin can mark attendance from the admit card view', function () {
    $enrollment = seedAdmitCardRecord();

    Livewire::test(ViewAdmitCard::class, ['record' => $enrollment->id])
        ->callAction('markAttendance')
        ->assertOk();

    expect($enrollment->fresh()->attended_at)->not->toBeNull()
        ->and($enrollment->fresh()->attendance_marked_by)->toBe(auth()->id());
});

test('admin can reset attendance from the admit card view', function () {
    $enrollment = seedAdmitCardRecord();
    $enrollment->update(['attended_at' => now(), 'attendance_marked_by' => auth()->id()]);

    Livewire::test(ViewAdmitCard::class, ['record' => $enrollment->id])
        ->callAction('resetAttendance')
        ->assertOk();

    expect($enrollment->fresh()->attended_at)->toBeNull()
        ->and($enrollment->fresh()->attendance_marked_by)->toBeNull();
});

test('attendance scanner marks a candidate present by roll number', function () {
    $enrollment = seedAdmitCardRecord();

    Livewire::test(AttendanceScanner::class)
        ->call('markAttendance', $enrollment->roll_number)
        ->assertSet('lastScan.status', 'success')
        ->assertSet('lastScan.roll_number', $enrollment->roll_number);

    expect($enrollment->fresh()->attended_at)->not->toBeNull();
});

test('attendance scanner extracts a roll number from a scanned url', function () {
    $enrollment = seedAdmitCardRecord();

    Livewire::test(AttendanceScanner::class)
        ->call('markAttendance', 'https://bditecms.test/verify?roll='.$enrollment->roll_number)
        ->assertSet('lastScan.status', 'success');

    expect($enrollment->fresh()->attended_at)->not->toBeNull();
});

test('attendance scanner rejects an unknown roll number', function () {
    Livewire::test(AttendanceScanner::class)
        ->call('markAttendance', 'ZZ-999999')
        ->assertSet('lastScan.status', 'danger');
});

test('attendance scanner warns when a candidate is already marked present', function () {
    $enrollment = seedAdmitCardRecord();
    $enrollment->update(['attended_at' => now(), 'attendance_marked_by' => auth()->id()]);

    Livewire::test(AttendanceScanner::class)
        ->call('markAttendance', $enrollment->roll_number)
        ->assertSet('lastScan.status', 'warning');
});

test('attendance scanner can mark attendance from a manually entered roll number', function () {
    $enrollment = seedAdmitCardRecord();

    Livewire::test(AttendanceScanner::class)
        ->set('manualRollNumber', $enrollment->roll_number)
        ->call('markManualAttendance')
        ->assertHasNoErrors();

    expect($enrollment->fresh()->attended_at)->not->toBeNull();
});
