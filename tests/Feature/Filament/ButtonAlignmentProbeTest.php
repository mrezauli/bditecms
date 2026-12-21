<?php

use App\Enums\RoleEnum;
use App\Filament\Resources\Questions\Pages\EditQuestion;
use App\Filament\Resources\Questions\RelationManagers\AnswersRelationManager;
use App\Models\Answer;
use App\Models\Question;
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

test('probe button markup', function () {
    $question = Question::factory()->create();
    $answer = Answer::factory()->for($question)->create();

    $editHtml = Livewire::test(EditQuestion::class, ['record' => $question->id])
        ->assertOk()
        ->html();

    $relationHtml = Livewire::test(AnswersRelationManager::class, [
        'ownerRecord' => $question,
        'pageClass' => EditQuestion::class,
    ])
        ->assertOk()
        ->html();

    file_put_contents('/private/var/folders/zz/fh02grs958v5jy1vq080fq6w0000gn/T/opencode/edit-question-buttons.html', $editHtml);
    file_put_contents('/private/var/folders/zz/fh02grs958v5jy1vq080fq6w0000gn/T/opencode/answers-relation-buttons.html', $relationHtml);

    expect($relationHtml)->toContain('Deactivate')
        ->and($relationHtml)->toContain('Delete');
});
