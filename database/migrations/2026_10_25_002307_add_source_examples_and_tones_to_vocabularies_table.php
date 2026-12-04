
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vocabularies', function (Blueprint $table) {
            $table->string('tones', 100)->nullable();

            $table->text('example_chinese')->nullable();
            $table->text('example_pinyin')->nullable();
            $table->text('example_spanish')->nullable();

            $table->string('source_license', 50)->nullable();
            $table->string('source_url')->nullable();
            $table->unsignedSmallInteger('source_level')->nullable();
            $table->text('source_attribution')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('vocabularies', function (Blueprint $table) {
            $table->dropColumn([
                'tones',
                'example_chinese',
                'example_pinyin',
                'example_spanish',
                'source_license',
                'source_url',
                'source_level',
                'source_attribution',
            ]);
        });
    }
};
