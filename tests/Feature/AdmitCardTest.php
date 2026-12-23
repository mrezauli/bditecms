<?php

use App\Enums\RoleEnum;
use App\Livewire\AdmitCards;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\QrCodeGenerator;
use Livewire\Livewire;

function createAdmitCardEnrollment(?User $owner = null): Enrollment
{
    $owner ??= User::factory()->create(['email_verified_at' => now()]);

    return Enrollment::factory()->create(['user_id' => $owner->id]);
}

test('guest cannot download an admit card', function () {
    $enrollment = createAdmitCardEnrollment();

    $this->get(route('admit.card.download', $enrollment))->assertRedirect(route('login'));
});

test('candidate can download their own admit card as pdf', function () {
    $owner = User::factory()->create(['email_verified_at' => now()]);
    $enrollment = createAdmitCardEnrollment($owner);

    $response = $this->actingAs($owner)->get(route('admit.card.download', $enrollment));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
});

test('another candidate cannot download someone else\'s admit card', function () {
    $enrollment = createAdmitCardEnrollment();
    $other = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($other)
        ->get(route('admit.card.download', $enrollment))
        ->assertForbidden();
});

test('super admin can download any admit card', function () {
    $enrollment = createAdmitCardEnrollment();
    $admin = User::factory()->create([
        'email_verified_at' => now(),
        'role' => RoleEnum::SuperAdmin->value,
    ]);

    $response = $this->actingAs($admin)->get(route('admit.card.download', $enrollment));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
});

test('qr code generator returns an embeddable png data uri', function () {
    $dataUri = app(QrCodeGenerator::class)->dataUri('FE-000001');

    expect($dataUri)->toStartWith('data:image/png;base64,');
});

test('an enrollment receives a stable roll number', function () {
    $enrollment = createAdmitCardEnrollment();

    expect($enrollment->roll_number)->not->toBeNull()
        ->and($enrollment->roll_number)->toMatch('/^[A-Z]{2,10}-\d{6}$/')
        ->and($enrollment->ensureRollNumber())->toBe($enrollment->roll_number);

    $rollNumber = $enrollment->roll_number;

    $enrollment->refresh();

    expect($enrollment->roll_number)->toBe($rollNumber);
});

test('candidate admit cards page lists their roll number and download link', function () {
    $owner = User::factory()->create(['email_verified_at' => now()]);
    $enrollment = createAdmitCardEnrollment($owner);

    Livewire::actingAs($owner)
        ->test(AdmitCards::class)
        ->assertOk()
        ->assertSee($enrollment->roll_number)
        ->assertSee(route('admit.card.download', $enrollment));
});

test('candidate can open the admit cards page', function () {
    $owner = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($owner)->get(route('admit.cards'))->assertOk();
});
