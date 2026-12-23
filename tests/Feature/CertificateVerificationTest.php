<?php

use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Intake;
use App\Models\Profile;
use App\Models\User;

function seedPasserEnrollment(): Enrollment
{
    $exam = Exam::factory()->create([
        'name' => 'Fundamental IT Engineer',
        'acronym' => 'FE',
        'level' => '2',
    ]);

    $intake = Intake::factory()->for($exam)->create([
        'name' => 'October 2025',
    ]);

    $user = User::factory()->create([
        'name' => 'Md. Test Passer',
        'email_verified_at' => now(),
    ]);

    Profile::factory()->create([
        'user_id' => $user->id,
        'date_of_birth' => '1996-05-17',
    ]);

    return Enrollment::factory()->passed('A1B2-C3D4')->create([
        'user_id' => $user->id,
        'exam_id' => $exam->id,
        'intake_id' => $intake->id,
    ]);
}

test('guests can open the certificate verification page', function () {
    $this->get(route('certificate.verify'))
        ->assertOk()
        ->assertSee('Verify an ITEE')
        ->assertSee('Passer ID');
});

test('a matching passer id shows the certificate holder details', function () {
    $enrollment = seedPasserEnrollment();

    $this->get(route('certificate.verify', ['passer_id' => 'A1B2-C3D4']))
        ->assertOk()
        ->assertSee('Certificate Verified')
        ->assertSee($enrollment->user->name)
        ->assertSee('Fundamental IT Engineer')
        ->assertSee('FE')
        ->assertSee('October 2025')
        ->assertSee('17 May 1996')
        ->assertDontSee('No Certificate Found');
});

test('passer id lookup is case insensitive and ignores surrounding whitespace', function () {
    seedPasserEnrollment();

    $this->get(route('certificate.verify', ['passer_id' => ' a1b2-c3d4 ']))
        ->assertOk()
        ->assertSee('Certificate Verified')
        ->assertSee('A1B2-C3D4');
});

test('unknown passer id shows the no certificate found message', function () {
    $this->get(route('certificate.verify', ['passer_id' => 'ZZ99-ZZ99']))
        ->assertOk()
        ->assertSee('No Certificate Found')
        ->assertDontSee('Certificate Verified');
});

test('passer id must use the XXXX-XXXX format', function () {
    seedPasserEnrollment();

    $this->get(route('certificate.verify', ['passer_id' => 'A1B2C3D4']))
        ->assertOk()
        ->assertSee('The passer ID must be in the XXXX-XXXX format.')
        ->assertDontSee('Certificate Verified');
});

test('soft deleted enrollments are not verifiable', function () {
    $enrollment = seedPasserEnrollment();
    $enrollment->delete();

    $this->get(route('certificate.verify', ['passer_id' => 'A1B2-C3D4']))
        ->assertOk()
        ->assertSee('No Certificate Found')
        ->assertDontSee($enrollment->user->name);
});

test('passer ids are stored in uppercase', function () {
    $enrollment = Enrollment::factory()->passed('ab12-cd34')->create();

    expect($enrollment->fresh()->passer_id)->toBe('AB12-CD34');
});
