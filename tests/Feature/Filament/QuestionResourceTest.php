<?php

use App\Enums\RoleEnum;
use App\Filament\Resources\Questions\Pages\EditQuestion;
use App\Filament\Resources\Questions\Pages\ListQuestions;
use App\Filament\Resources\Questions\Pages\ViewQuestion;
use App\Filament\Resources\Questions\QuestionResource;
use App\Filament\Resources\Questions\RelationManagers\AnswersRelationManager;
use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel('super-admin');

    $this->actingAs(User::factory()->create([
        'email_verified_at' => now(),
        'role' => RoleEnum::SuperAdmin,
    ]));
});

test('question pages render the answers relation manager', function (string $page) {
    $question = Question::factory()->create();

    $this->get(QuestionResource::getUrl($page, ['record' => $question]))
        ->assertOk()
        ->assertSeeLivewire(AnswersRelationManager::class);
})->with([
    'view' => ['view'],
    'edit' => ['edit'],
]);

test('answers relation manager lists only the answers of its question', function () {
    $question = Question::factory()->create();
    $answers = Answer::factory()->count(2)->for($question)->create();
    $otherAnswer = Answer::factory()->for(Question::factory()->create())->create();

    Livewire::test(AnswersRelationManager::class, [
        'ownerRecord' => $question,
        'pageClass' => ViewQuestion::class,
    ])
        ->assertOk()
        ->assertCanSeeTableRecords($answers)
        ->assertCanNotSeeTableRecords([$otherAnswer]);
});

test('admin can create an answer from the question relation manager', function () {
    $question = Question::factory()->create();

    Livewire::test(AnswersRelationManager::class, [
        'ownerRecord' => $question,
        'pageClass' => EditQuestion::class,
    ])
        ->callAction(TestAction::make(CreateAction::class)->table(), [
            'label' => 'A',
            'content' => 'Yes',
        ])
        ->assertNotified();

    $this->assertDatabaseHas(Answer::class, [
        'question_id' => $question->id,
        'label' => 'A',
        'content' => 'Yes',
    ]);
});

test('questions list shows the number of answers per question', function () {
    $question = Question::factory()->create();
    Answer::factory()->count(2)->for($question)->create();

    Livewire::test(ListQuestions::class)
        ->assertOk()
        ->assertTableColumnStateSet('answers_count', 2, record: $question);
});
