
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vocabularies', function (Blueprint $table) {
            $table->id();

            // Identificación curricular
            $table->string('syllabus_version', 30)
                ->default('HSK3.0-2025');

            $table->unsignedSmallInteger('syllabus_number');

            // Información lingüística
            $table->string('hanzi', 100);
            $table->string('pinyin', 150);
            $table->string('pinyin_normalized', 150)->nullable();

            $table->string('part_of_speech', 50)->nullable();

            // Traducciones y documentación
            $table->text('meaning_es')->nullable();
            $table->text('meaning_en')->nullable();
            $table->text('notes')->nullable();
            $table->string('source_reference')->nullable();

            // Estado de revisión del contenido
            $table->string('validation_status', 20)
                ->default('pending');

            $table->timestamps();

            $table->unique(
                ['syllabus_version', 'syllabus_number'],
                'vocabulary_syllabus_number_unique'
            );

            $table->index('hanzi');
            $table->index('pinyin');
            $table->index('validation_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vocabularies');
    }
};
