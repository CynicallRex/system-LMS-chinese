
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->foreignId('vocabulary_id')
                ->nullable()
                ->constrained('vocabularies')
                ->nullOnDelete();

            $table->string('type', 50);
            $table->text('prompt');
            $table->json('options')->nullable();
            $table->string('correct_answer');
            $table->text('explanation')->nullable();
            $table->boolean('is_active')->default(true);

            $table->index(['type', 'is_active']);
        });

        Schema::table('study_sessions', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();

            $table->unsignedInteger('total_questions')->default(0);
            $table->unsignedInteger('correct_answers')->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
        });

        Schema::table('answer_attempts', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('study_session_id')
                ->constrained('study_sessions')
                ->cascadeOnDelete();

            $table->foreignId('exercise_id')
                ->nullable()
                ->constrained('exercises')
                ->nullOnDelete();

            $table->foreignId('vocabulary_id')
                ->nullable()
                ->constrained('vocabularies')
                ->nullOnDelete();

            $table->text('submitted_answer');
            $table->boolean('is_correct');
            $table->unsignedInteger('response_time_ms')->nullable();

            $table->index(['user_id', 'created_at']);
        });

        Schema::table('learning_progress', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('vocabulary_id')
                ->constrained('vocabularies')
                ->cascadeOnDelete();

            $table->unsignedInteger('repetitions')->default(0);
            $table->unsignedInteger('correct_count')->default(0);
            $table->unsignedInteger('incorrect_count')->default(0);
            $table->unsignedInteger('interval_days')->default(0);

            $table->decimal('ease_factor', 4, 2)->default(2.50);

            $table->timestamp('last_reviewed_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('mastered_at')->nullable();

            $table->unique(
                ['user_id', 'vocabulary_id'],
                'learning_progress_user_vocabulary_unique'
            );

            $table->index(['user_id', 'due_at']);
        });
    }

    public function down(): void
    {
        Schema::table('learning_progress', function (Blueprint $table) {
            $table->dropUnique(
                'learning_progress_user_vocabulary_unique'
            );
            $table->dropIndex(['user_id', 'due_at']);

            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('vocabulary_id');

            $table->dropColumn([
                'repetitions',
                'correct_count',
                'incorrect_count',
                'interval_days',
                'ease_factor',
                'last_reviewed_at',
                'due_at',
                'mastered_at',
            ]);
        });

        Schema::table('answer_attempts', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);

            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('study_session_id');
            $table->dropConstrainedForeignId('exercise_id');
            $table->dropConstrainedForeignId('vocabulary_id');

            $table->dropColumn([
                'submitted_answer',
                'is_correct',
                'response_time_ms',
            ]);
        });

        Schema::table('study_sessions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');

            $table->dropColumn([
                'started_at',
                'completed_at',
                'total_questions',
                'correct_answers',
                'duration_seconds',
            ]);
        });

        Schema::table('exercises', function (Blueprint $table) {
            $table->dropIndex(['type', 'is_active']);
            $table->dropConstrainedForeignId('vocabulary_id');

            $table->dropColumn([
                'type',
                'prompt',
                'options',
                'correct_answer',
                'explanation',
                'is_active',
            ]);
        });
    }
};
