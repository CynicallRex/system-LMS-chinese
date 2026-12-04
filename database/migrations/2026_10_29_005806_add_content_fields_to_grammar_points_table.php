<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grammar_points', function (Blueprint $table) {
            $table->string('syllabus_version', 30)
                ->default('HSK3.0-2025');

            $table->unsignedTinyInteger('source_level');

            $table->unsignedSmallInteger('syllabus_number');

            $table->string('title', 180);

            $table->string('slug', 200)->unique();

            $table->text('explanation_es');

            $table->string('structure', 500);

            $table->text('usage_notes')->nullable();

            $table->text('common_mistakes')->nullable();

            $table->string('source_name', 180)->nullable();

            $table->string('source_url', 500)->nullable();

            $table->string('source_license', 150)->nullable();

            $table->boolean('is_published')->default(false);

            $table->unique(
                ['syllabus_version', 'source_level', 'syllabus_number'],
                'grammar_points_syllabus_level_number_unique'
            );

            $table->index(
                ['source_level', 'is_published'],
                'grammar_points_level_published_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('grammar_points', function (Blueprint $table) {
            $table->dropUnique('grammar_points_slug_unique');

            $table->dropUnique(
                'grammar_points_syllabus_level_number_unique'
            );

            $table->dropIndex(
                'grammar_points_level_published_index'
            );

            $table->dropColumn([
                'syllabus_version',
                'source_level',
                'syllabus_number',
                'title',
                'slug',
                'explanation_es',
                'structure',
                'usage_notes',
                'common_mistakes',
                'source_name',
                'source_url',
                'source_license',
                'is_published',
            ]);
        });
    }
};
