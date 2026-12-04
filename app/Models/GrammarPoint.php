<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GrammarPoint extends Model
{
    protected $fillable = [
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
    ];

    protected function casts(): array
    {
        return [
            'source_level' => 'integer',
            'syllabus_number' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeForLevel(
        Builder $query,
        int $level
    ): Builder {
        return $query
            ->where('syllabus_version', 'HSK3.0-2025')
            ->where('source_level', $level);
    }
}
