<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Vocabulary extends Model
{
    protected $fillable = [
        'syllabus_version',
        'syllabus_number',
        'hanzi',
        'pinyin',
        'pinyin_normalized',
        'tones',
        'part_of_speech',
        'meaning_es',
        'meaning_en',
        'notes',
        'source_reference',
        'validation_status',
        'example_chinese',
        'example_pinyin',
        'example_spanish',
        'source_license',
        'source_url',
        'source_level',
        'source_attribution',
    ];

    protected function casts(): array
    {
        return [
            'syllabus_number' => 'integer',
            'source_level' => 'integer',
        ];
    }

    /**
     * Filtra vocabulario perteneciente a un nivel HSK concreto.
     */
    public function scopeForLevel(Builder $query, int $level): Builder
    {
        return $query->where('source_level', $level);
    }

    /**
     * Filtra vocabulario de una versión concreta del syllabus.
     */
    public function scopeForSyllabus(Builder $query, string $version): Builder
    {
        return $query->where('syllabus_version', $version);
    }

    /**
     * Busca una palabra concreta por sus caracteres chinos.
     */
    public function scopeByHanzi(Builder $query, string $hanzi): Builder
    {
        return $query->where('hanzi', $hanzi);
    }

    /**
     * Obtiene vocabulario HSK de un nivel y versión determinados.
     */
    public static function forHskLevel(
        int $level,
        string $syllabusVersion = 'HSK3.0-2025'
    ) {
        return static::query()
            ->forLevel($level)
            ->forSyllabus($syllabusVersion)
            ->orderBy('syllabus_number')
            ->get();
    }

    /**
     * Busca una palabra por sus caracteres chinos dentro de un nivel HSK.
     */
    public static function findByHanzi(
        string $hanzi,
        int $level = 1,
        string $syllabusVersion = 'HSK3.0-2025'
    ): ?self {
        return static::query()
            ->forLevel($level)
            ->forSyllabus($syllabusVersion)
            ->byHanzi($hanzi)
            ->first();
    }

    /**
     * Obtiene varias palabras por sus caracteres chinos.
     *
     * Mantiene el orden del syllabus_number para que el resultado
     * sea predecible para el motor de ejercicios.
     */
    public static function findByHanziList(
        array $hanziList,
        int $level = 1,
        string $syllabusVersion = 'HSK3.0-2025'
    ) {
        if (empty($hanziList)) {
            return collect();
        }

        return static::query()
            ->forLevel($level)
            ->forSyllabus($syllabusVersion)
            ->whereIn('hanzi', $hanziList)
            ->orderBy('syllabus_number')
            ->get();
    }
}
