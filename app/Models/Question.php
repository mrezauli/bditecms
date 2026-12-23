<?php

namespace App\Models;

use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\ModelStatus\HasStatuses;

#[Fillable(['label', 'content'])]
class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory, HasStatuses, SoftDeletes;

    /**
     * Enrollment answer columns in display order.
     *
     * @var array<int, string>
     */
    public const ANSWER_FIELDS = [
        'first_answer_id',
        'second_answer_id',
        'third_answer_id',
        'fourth_answer_id',
        'fifth_answer_id',
        'sixth_answer_id',
        'seventh_answer_id',
        'eighth_answer_id',
        'ninth_answer_id',
        'tenth_answer_id',
        'eleventh_answer_id',
    ];

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Resolve the enrollment answer column for this question's label (Q1 → first_answer_id).
     */
    public function answerField(): ?string
    {
        $number = (int) preg_replace('/\D+/', '', $this->label);

        return self::ANSWER_FIELDS[$number - 1] ?? null;
    }

    /**
     * Order questions numerically by their label (Q2 before Q10).
     */
    public static function orderedByLabel(): Collection
    {
        return static::currentStatus('active')
            ->get()
            ->sortBy(fn (self $question) => (int) preg_replace('/\D+/', '', $question->label))
            ->values();
    }
}
