<?php

namespace App\Models;

use Database\Factories\EnrollmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\ModelStatus\HasStatuses;

#[Fillable(['user_id', 'passer_id', 'roll_number', 'intake_id', 'exam_id', 'type_id', 'site_id', 'first_answer_id', 'second_answer_id', 'third_answer_id', 'fourth_answer_id', 'fifth_answer_id', 'sixth_answer_id', 'seventh_answer_id', 'eighth_answer_id', 'ninth_answer_id', 'tenth_answer_id', 'eleventh_answer_id', 'am_exam', 'pm_exam', 'attended_at', 'attendance_marked_by'])]
class Enrollment extends Model
{
    /** @use HasFactory<EnrollmentFactory> */
    use HasFactory, HasStatuses, SoftDeletes;

    /**
     * Passer ID format: four alphanumeric characters, a hyphen, four more.
     */
    public const PASSER_ID_PATTERN = '/^[A-Za-z0-9]{4}-[A-Za-z0-9]{4}$/';

    protected static function booted(): void
    {
        static::created(function (self $enrollment): void {
            $enrollment->ensureRollNumber();
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attended_at' => 'datetime',
        ];
    }

    /**
     * Give this enrollment a stable, human-readable roll number.
     */
    public function ensureRollNumber(): string
    {
        if (blank($this->roll_number)) {
            $this->loadMissing('exam');

            $this->forceFill([
                'roll_number' => self::generateRollNumber((int) $this->id, $this->exam?->acronym),
            ])->saveQuietly();
        }

        return (string) $this->roll_number;
    }

    public static function generateRollNumber(int $id, ?string $examAcronym = null): string
    {
        $prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $examAcronym ?? '') ?? '');

        if ($prefix === '') {
            $prefix = 'BD';
        }

        $prefix = substr($prefix, 0, 10);

        return $prefix.'-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }

    public function hasAttended(): bool
    {
        return $this->attended_at !== null;
    }

    /**
     * Passer IDs are stored in a canonical uppercase format (XXXX-XXXX).
     */
    protected function passerId(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => filled($value) ? strtoupper(trim($value)) : null,
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function examType(): ?string
    {
        return $this->type?->name;
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function firstAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'first_answer_id');
    }

    public function secondAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'second_answer_id');
    }

    public function thirdAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'third_answer_id');
    }

    public function fourthAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'fourth_answer_id');
    }

    public function fifthAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'fifth_answer_id');
    }

    public function sixthAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'sixth_answer_id');
    }

    public function seventhAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'seventh_answer_id');
    }

    public function eighthAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'eighth_answer_id');
    }

    public function ninthAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'ninth_answer_id');
    }

    public function tenthAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'tenth_answer_id');
    }

    public function eleventhAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'eleventh_answer_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function attendanceMarkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attendance_marked_by');
    }

    /**
     * Canonical fee for compliance: IP 500, FE half 500, FE both 1000.
     * DB fee columns are kept for display but gateway always uses this.
     */
    public function getFeeAttribute(): float
    {
        $exam = $this->exam;

        // IP exam is always 500 BDT
        if ($exam && $exam->acronym === 'IP') {
            return 500.00;
        }

        // FE: Both sessions = 1000 BDT, any half/single = 500 BDT
        if ($this->type?->name === 'FE: Both - Morning (AM) & Afternoon (PM) Exam') {
            return 1000.00;
        }

        return 500.00;
    }
}
