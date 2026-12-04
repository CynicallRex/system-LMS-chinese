<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vocabularies', function (Blueprint $table) {
            $table->dropUnique('vocabulary_syllabus_number_unique');

            $table->unique(
                ['syllabus_version', 'source_level', 'syllabus_number'],
                'vocabulary_version_level_number_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('vocabularies', function (Blueprint $table) {
            $table->dropUnique('vocabulary_version_level_number_unique');

            $table->unique(
                ['syllabus_version', 'syllabus_number'],
                'vocabulary_syllabus_number_unique'
            );
        });
    }
};