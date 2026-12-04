<?php

namespace App\Http\Controllers;

use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VocabularyController extends Controller
{
    
public function index(Request $request): View
{
    $level = $request->integer('level', 1);

    if (! in_array($level, [1, 2, 3], true)) {
        $level = 1;
    }

    $search = trim((string) $request->query('q', ''));

    $allowedFilters = ['all', 'meaning', 'pinyin', 'hanzi', 'example'];

    $searchBy = (string) $request->query('search_by', 'all');

    if (! in_array($searchBy, $allowedFilters, true)) {
        $searchBy = 'all';
    }

    $query = Vocabulary::query()
        ->where('source_level', $level)
        ->where('syllabus_version', 'HSK3.0-2025');

    if ($search !== '') {
        $query->where(function ($subQuery) use ($search, $searchBy) {
            switch ($searchBy) {
                case 'meaning':
                    $subQuery->where('meaning_es', 'like', "%{$search}%");
                    break;

                case 'pinyin':
                    $subQuery->where('pinyin', 'like', "%{$search}%");
                    break;

                case 'hanzi':
                    $subQuery->where('hanzi', 'like', "%{$search}%");
                    break;

                case 'example':
                    $subQuery
                        ->where('example_chinese', 'like', "%{$search}%")
                        ->orWhere('example_pinyin', 'like', "%{$search}%")
                        ->orWhere('example_spanish', 'like', "%{$search}%");
                    break;

                default:
                    $subQuery
                        ->where('hanzi', 'like', "%{$search}%")
                        ->orWhere('pinyin', 'like', "%{$search}%")
                        ->orWhere('meaning_es', 'like', "%{$search}%")
                        ->orWhere('example_chinese', 'like', "%{$search}%")
                        ->orWhere('example_pinyin', 'like', "%{$search}%")
                        ->orWhere('example_spanish', 'like', "%{$search}%");
                    break;
            }
        });
    }

    $vocabularies = $query
        ->orderBy('syllabus_number')
        ->paginate(20)
        ->withQueryString();

    $totalVocabulary = Vocabulary::query()
        ->where('source_level', $level)
        ->where('syllabus_version', 'HSK3.0-2025')
        ->count();

    return view('vocabulary.index', [
        'vocabularies' => $vocabularies,
        'search' => $search,
        'searchBy' => $searchBy,
        'level' => $level,
        'totalVocabulary' => $totalVocabulary,
    ]);
}

    public function show(Vocabulary $vocabulary): View
    {
        abort_unless(
            in_array($vocabulary->source_level, [1, 2, 3], true)
            && $vocabulary->syllabus_version === 'HSK3.0-2025',
            404
        );

        return view('vocabulary.show', [
            'word' => $vocabulary,
        ]);
    }
}
