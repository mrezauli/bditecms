<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->string('roll_number', 20)->nullable()->unique()->after('passer_id');
            $table->timestamp('attended_at')->nullable()->after('pm_exam');
            $table->foreignId('attendance_marked_by')->nullable()->after('attended_at')->constrained('users')->nullOnDelete();
        });

        $acronyms = DB::table('exams')->pluck('acronym', 'id');

        DB::table('enrollments')
            ->whereNull('roll_number')
            ->orderBy('id')
            ->chunkById(200, function ($enrollments) use ($acronyms): void {
                foreach ($enrollments as $enrollment) {
                    $prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($acronyms[$enrollment->exam_id] ?? '')) ?? '');

                    if ($prefix === '') {
                        $prefix = 'BD';
                    }

                    $prefix = substr($prefix, 0, 10);

                    DB::table('enrollments')
                        ->where('id', $enrollment->id)
                        ->update([
                            'roll_number' => $prefix.'-'.str_pad((string) $enrollment->id, 6, '0', STR_PAD_LEFT),
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['attendance_marked_by']);
            $table->dropColumn(['roll_number', 'attended_at', 'attendance_marked_by']);
        });
    }
};
