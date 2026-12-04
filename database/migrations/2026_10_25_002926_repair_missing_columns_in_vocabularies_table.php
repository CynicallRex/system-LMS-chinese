
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vocabularies', function (Blueprint $table) {
            if (!Schema::hasColumn('vocabularies', 'syllabus_version')) {
                $table->string('syllabus_version', 30)
                    ->default('HSK3.0-2025');
            }

            if (!Schema::hasColumn('vocabularies', 'syllabus_number')) {
                $table->unsignedSmallInteger('syllabus_number')->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'hanzi')) {
                $table->string('hanzi', 100)->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'pinyin')) {
                $table->string('pinyin', 150)->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'pinyin_normalized')) {
                $table->string('pinyin_normalized', 150)->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'part_of_speech')) {
                $table->string('part_of_speech', 50)->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'meaning_es')) {
                $table->text('meaning_es')->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'meaning_en')) {
                $table->text('meaning_en')->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'notes')) {
                $table->text('notes')->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'source_reference')) {
                $table->string('source_reference')->nullable();
            }

            if (!Schema::hasColumn('vocabularies', 'validation_status')) {
                $table->string('validation_status', 20)
                    ->default('pending');
            }
        });
    }

    public function down(): void
    {
        // No eliminar columnas automáticamente:
        // podrían contener datos válidos.
    }
};
