<?php

use App\Models\Answer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreignIdFor(Answer::class, 'tenth_answer_id')->nullable()->after('ninth_answer_id');
            $table->foreignIdFor(Answer::class, 'eleventh_answer_id')->nullable()->after('tenth_answer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn(['tenth_answer_id', 'eleventh_answer_id']);
        });
    }
};
