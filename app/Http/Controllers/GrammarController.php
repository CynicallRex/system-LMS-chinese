<?php

namespace App\Http\Controllers;

use App\Models\GrammarPoint;
use Illuminate\Http\Request;

class GrammarController extends Controller
{
    public function index(Request $request)
    {
        $level = (int) $request->query('level', 1);

        if (! in_array($level, [1, 2, 3], true)) {
            $level = 1;
        }

        $lessons = GrammarPoint::query()
            ->published()
            ->forLevel($level)
            ->orderBy('syllabus_number')
            ->get();

        $availableCounts = [];

        foreach ([1, 2, 3] as $optionLevel) {
            $availableCounts[$optionLevel] = GrammarPoint::query()
                ->published()
                ->forLevel($optionLevel)
                ->count();
        }

        return view('grammar.index', compact(
            'lessons',
            'level',
            'availableCounts'
        ));
    }

    public function show(GrammarPoint $grammarPoint)
    {
        abort_unless($grammarPoint->is_published, 404);

        abort_unless(
            $grammarPoint->syllabus_version === 'HSK3.0-2025',
            404
        );

        $previousLesson = GrammarPoint::query()
            ->published()
            ->forLevel($grammarPoint->source_level)
            ->where('syllabus_number', '<', $grammarPoint->syllabus_number)
            ->orderByDesc('syllabus_number')
            ->first();

        $nextLesson = GrammarPoint::query()
            ->published()
            ->forLevel($grammarPoint->source_level)
            ->where('syllabus_number', '>', $grammarPoint->syllabus_number)
            ->orderBy('syllabus_number')
            ->first();

        return view('grammar.show', compact(
            'grammarPoint',
            'previousLesson',
            'nextLesson'
        ));
    }
}
