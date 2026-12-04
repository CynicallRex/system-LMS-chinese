<?php

namespace App\Http\Controllers;

use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExerciseController extends Controller
{
    private const VERSION = 'HSK3.0-2025';

    private const TYPES = [
        'hanzi_meaning' => 'Hanzi → significado',
        'meaning_hanzi' => 'Significado → hanzi',
        'hanzi_pinyin' => 'Hanzi → pinyin',
        'pinyin_meaning' => 'Pinyin → significado',
    ];

    /**
     * Mostrar el menú de configuración.
     */
    public function index(): View
    {
        $counts = Vocabulary::query()
            ->where('syllabus_version', self::VERSION)
            ->whereIn('source_level', [1, 2, 3])
            ->selectRaw('source_level, COUNT(*) as total')
            ->groupBy('source_level')
            ->pluck('total', 'source_level')
            ->all();

        return view('exercises.index', [
            'vocabularyCounts' => $counts,
            'types' => self::TYPES,
        ]);
    }

    /**
     * Generar e iniciar una práctica libre.
     */
    public function start(Request $request): RedirectResponse
    {
        $validated = $request->validate([
    'level' => ['required', 'integer', 'in:1,2,3'],
    'types' => ['required', 'array', 'min:1'],
    'types.*' => [
        'required',
        'string',
        'in:all,hanzi_meaning,meaning_hanzi,hanzi_pinyin,pinyin_meaning',
    ],
    'count' => ['required', 'integer', 'min:1', 'max:100'],
]);

$level = (int) $validated['level'];
$selectedTypes = array_values(array_unique($validated['types']));
$requestedCount = (int) $validated['count'];

if (in_array('all', $selectedTypes, true)) {
    $selectedTypes = array_keys(self::TYPES);
}

        $words = Vocabulary::query()
            ->where('syllabus_version', self::VERSION)
            ->where('source_level', $level)
            ->whereNotNull('hanzi')
            ->whereNotNull('pinyin')
            ->whereNotNull('meaning_es')
            ->get([
                'id',
                'hanzi',
                'pinyin',
                'meaning_es',
            ])
            ->filter(fn ($word) =>
                trim((string) $word->hanzi) !== ''
                && trim((string) $word->pinyin) !== ''
                && trim((string) $word->meaning_es) !== ''
            )
            ->values();

        if ($words->count() < 4) {
            return back()
                ->withErrors([
                    'count' => 'Este nivel no tiene suficientes palabras válidas para generar las opciones.',
                ])
                ->withInput();
        }

        $questions = [];

        $shuffledWords = $words->shuffle()->values();

foreach ($shuffledWords as $word) {
    if (count($questions) >= $requestedCount) {
        break;
    }

    $type = $selectedTypes[array_rand($selectedTypes)];
            if (count($questions) >= $requestedCount) {
                break;
            }

            $correctAnswer = $this->answerLabel($word, $type);

            $distractors = $words
                ->where('id', '!=', $word->id)
                ->filter(fn ($candidate) =>
                    trim($this->answerLabel($candidate, $type))
                    !== trim($correctAnswer)
                )
                ->unique(fn ($candidate) =>
                    mb_strtolower(trim($this->answerLabel($candidate, $type)))
                )
                ->shuffle()
                ->take(3)
                ->map(fn ($candidate) =>
                    $this->answerLabel($candidate, $type)
                )
                ->values()
                ->all();

            if (count($distractors) < 3) {
                continue;
            }

            $options = array_merge(
                [$correctAnswer],
                $distractors
            );

            shuffle($options);

            $prompt = match ($type) {
                'hanzi_meaning' => $word->hanzi,
                'meaning_hanzi' => $word->meaning_es,
                'hanzi_pinyin' => $word->hanzi,
                'pinyin_meaning' => $word->pinyin,
            };

            $instruction = match ($type) {
                'hanzi_meaning' => '¿Qué significa esta palabra?',
                'meaning_hanzi' => '¿Qué carácter chino corresponde a este significado?',
                'hanzi_pinyin' => '¿Cuál es el pinyin correcto?',
                'pinyin_meaning' => '¿Qué significa esta palabra?',
            };

            $questions[] = [
                'vocabulary_id' => $word->id,
                'prompt' => $prompt,
                'instruction' => $instruction,
                'options' => $options,
                'correct_index' => array_search(
                    $correctAnswer,
                    $options,
                    true
                ),
                'explanation' => trim(
                    "{$word->hanzi} · {$word->pinyin} — {$word->meaning_es}"
                ),
            ];
        }

        if (count($questions) < $requestedCount) {
            return back()
                ->withErrors([
                    'count' => 'No fue posible generar todas las preguntas solicitadas con opciones distintas. Prueba con una cantidad menor.',
                ])
                ->withInput();
        }

        session([
            'hsk_practice' => [
                'level' => $level,
                'type' => $type,
                'type_label' => implode(
    ', ',
    array_map(
        fn ($selectedType) => self::TYPES[$selectedType],
        $selectedTypes
    )
),
                'total' => count($questions),
                'current' => 0,
                'questions' => $questions,
                'answers' => [],
            ],
        ]);

        return redirect()->route('exercises.practice');
    }

    /**
     * Mostrar la pregunta actual y, si ya fue contestada,
     * mostrar la corrección inmediata.
     */
    public function practice(Request $request): View|RedirectResponse
    {
        $practice = $request->session()->get('hsk_practice');

        if (! is_array($practice) || empty($practice['questions'])) {
            return redirect()
                ->route('exercises.index')
                ->with('info', 'Configura una práctica para comenzar.');
        }

        $current = $practice['current'];

        if ($current >= $practice['total']) {
            return redirect()->route('exercises.result');
        }

        $question = $practice['questions'][$current];
        $answer = $practice['answers'][$current] ?? null;

        $publicQuestion = [
            'prompt' => $question['prompt'],
            'instruction' => $question['instruction'],
            'options' => $question['options'],
        ];

        $feedback = null;

        if ($answer !== null) {
            $feedback = [
                'is_correct' => $answer['is_correct'],
                'selected_index' => $answer['selected_index'],
                'correct_index' => $question['correct_index'],
                'correct_answer' => $question['options'][
                    $question['correct_index']
                ],
                'explanation' => $question['explanation'],
            ];
        }

        return view('exercises.practice', [
            'practice' => $practice,
            'question' => $publicQuestion,
            'feedback' => $feedback,
            'questionNumber' => $current + 1,
        ]);
    }

    /**
     * Comprobar la respuesta en el servidor.
     */
    public function answer(Request $request): RedirectResponse
    {
        $practice = $request->session()->get('hsk_practice');

        if (! is_array($practice) || empty($practice['questions'])) {
            return redirect()->route('exercises.index');
        }

        $current = $practice['current'];

        if ($current >= $practice['total']) {
            return redirect()->route('exercises.result');
        }

        // Evitar que se conteste dos veces la misma pregunta.
        if (isset($practice['answers'][$current])) {
            return redirect()->route('exercises.practice');
        }

        $question = $practice['questions'][$current];

        $validated = $request->validate([
            'option' => [
                'required',
                'integer',
                'min:0',
                'max:' . (count($question['options']) - 1),
            ],
        ]);

        $selectedIndex = (int) $validated['option'];

        $practice['answers'][$current] = [
            'selected_index' => $selectedIndex,
            'is_correct' => (
                $selectedIndex === $question['correct_index']
            ),
        ];

        $request->session()->put('hsk_practice', $practice);

        return redirect()->route('exercises.practice');
    }

    /**
     * Avanzar únicamente después de contestar.
     */
    public function next(Request $request): RedirectResponse
    {
        $practice = $request->session()->get('hsk_practice');

        if (! is_array($practice) || empty($practice['questions'])) {
            return redirect()->route('exercises.index');
        }

        $current = $practice['current'];

        if (! isset($practice['answers'][$current])) {
            return redirect()->route('exercises.practice');
        }

        $practice['current']++;

        $request->session()->put('hsk_practice', $practice);

        if ($practice['current'] >= $practice['total']) {
            return redirect()->route('exercises.result');
        }

        return redirect()->route('exercises.practice');
    }

    /**
     * Mostrar los resultados finales de la práctica libre.
     */
    public function result(Request $request): View|RedirectResponse
    {
        $practice = $request->session()->get('hsk_practice');

        if (! is_array($practice) || empty($practice['questions'])) {
            return redirect()->route('exercises.index');
        }

        if ($practice['current'] < $practice['total']) {
            return redirect()->route('exercises.practice');
        }

        $correct = collect($practice['answers'])
            ->where('is_correct', true)
            ->count();

        $total = $practice['total'];

        $results = [
            'level' => $practice['level'],
            'type_label' => $practice['type_label'],
            'total' => $total,
            'correct' => $correct,
            'incorrect' => $total - $correct,
            'percentage' => $total > 0
                ? (int) round(($correct / $total) * 100)
                : 0,
        ];

        return view('exercises.result', [
            'results' => $results,
        ]);
    }

    /**
     * Mantener compatible el antiguo enlace de vocabulario.
     */
    public function vocabulary(): RedirectResponse
    {
        return redirect()->route('exercises.index');
    }

    /**
     * Obtener el texto que se mostrará como opción.
     */
    private function answerLabel(
        Vocabulary $word,
        string $type
    ): string {
        return match ($type) {
            'hanzi_meaning', 'pinyin_meaning' => (string) $word->meaning_es,
            'meaning_hanzi' => (string) $word->hanzi,
            'hanzi_pinyin' => (string) $word->pinyin,
        };
    }
}
