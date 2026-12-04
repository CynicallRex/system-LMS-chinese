<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Evitar crear el índice único si existen números duplicados.
        $duplicados = DB::table('vocabularies')
            ->select('syllabus_version', 'syllabus_number')
            ->whereNotNull('syllabus_number')
            ->groupBy('syllabus_version', 'syllabus_number')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicados) {
            throw new \RuntimeException(
    'Hay números de temario duplicados. No se crearon los índices.'
);
        }

        Schema::table('vocabularies', function (Blueprint $table) {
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
        Schema::table('vocabularies', function (Blueprint $table) {
            $table->dropUnique('vocabulary_syllabus_number_unique');
            $table->dropIndex(['hanzi']);
            $table->dropIndex(['pinyin']);
            $table->dropIndex(['validation_status']);
        });
    }
};