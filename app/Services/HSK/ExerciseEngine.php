<?php

namespace App\Services\HSK;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ExerciseEngine
{
    public const SESSION_KEY = 'hsk_grammar_practice';

    /**
     * Dificultades disponibles para los ejercicios.
     */
    public const DIFFICULTIES = [
        'basic' => 'Básica',
        'intermediate' => 'Intermedia',
        'hard' => 'Difícil',
        'mixed' => 'Mixta',
    ];

    public function __construct(
        private ExerciseBank $bank,
        private ExerciseSelector $selector,
        private ExerciseEvaluator $evaluator,
        private ExercisePresentation $presentation
    ) {}

    /**
     * Inicia una nueva sesión de práctica.
     */
    public function start(array $config): array
    {
        /*
         * Por ahora trabajamos exclusivamente con HSK1,
         * lecciones 1–5.
         */
        $lessonNumbers = array_values(
            array_unique(
                array_map(
                    'intval',
                    $config['lessons'] ?? []
                )
            )
        );

        $lessonNumbers = array_values(
            array_filter(
                $lessonNumbers,
                fn ($number) => $number >= 1 && $number <= 5
            )
        );

        if (!$lessonNumbers) {
            throw ValidationException::withMessages([
                'lessons' => 'Selecciona al menos una lección disponible.',
            ]);
        }

        /*
         * "all" representa todas las modalidades.
         *
         * No se almacena como modalidad real.
         */
        $requestedTypes = $config['types'] ?? [];

        if (
            empty($requestedTypes)
            || in_array('all', $requestedTypes, true)
        ) {
            $types = array_keys(
                $this->bank->availableTypes()
            );
        } else {
            $types = array_values(
                array_intersect(
                    array_keys(
                        $this->bank->availableTypes()
                    ),
                    $requestedTypes
                )
            );
        }

        if (!$types) {
            throw ValidationException::withMessages([
                'types' => 'Selecciona al menos una modalidad de ejercicio.',
            ]);
        }

        /*
         * Validamos la dificultad dentro del Engine para que
         * el servicio también sea seguro cuando se utiliza
         * fuera del controlador.
         */
        $difficulty = $config['difficulty'] ?? 'mixed';

        if (!array_key_exists(
            $difficulty,
            self::DIFFICULTIES
        )) {
            throw ValidationException::withMessages([
                'difficulty' => 'La dificultad seleccionada no es válida.',
            ]);
        }

        /*
         * Obtenemos las preguntas disponibles.
         */
        $questions = $this->bank->getQuestions(
            $lessonNumbers,
            $types,
            $difficulty
        );

        if (!$questions) {
            throw ValidationException::withMessages([
                'types' => 'No hay ejercicios disponibles con esa configuración.',
            ]);
        }

        /*
         * Cantidad solicitada.
         */
        $count = max(
            1,
            min(
                100,
                (int) (
                    $config['count'] ?? 20
                )
            )
        );

        /*
         * El selector se encarga de elegir las preguntas
         * y, cuando corresponde, distribuir las dificultades.
         */
        $selected = $this->selector->select(
            $questions,
            $count,
            $difficulty
        );

        if (!$selected) {
            throw ValidationException::withMessages([
                'types' => 'No fue posible seleccionar ejercicios para esta configuración.',
            ]);
        }

        /*
         * Preparamos cada pregunta para su presentación.
         *
         * En "mixed" utilizamos la dificultad REAL asignada
         * por ExerciseSelector.
         */
        $selected = array_map(
            function (array $question) use ($difficulty): array {

                $questionDifficulty = $difficulty;

                if ($difficulty === 'mixed') {
                    $questionDifficulty =
                        $question['difficulty']
                        ?? 'basic';
                }

                /*
                 * Si una pregunta no trae una dificultad válida,
                 * utilizamos básica como fallback seguro.
                 */
                if (!array_key_exists(
                    $questionDifficulty,
                    self::DIFFICULTIES
                )) {
                    $questionDifficulty = 'basic';
                }

                /*
                 * Guardamos la dificultad efectiva dentro
                 * de la pregunta.
                 *
                 * Esto es especialmente importante para
                 * sesiones mixtas.
                 */
                $question['difficulty'] =
                    $questionDifficulty;

                return $this->presentation->prepare(
                    $question,
                    $questionDifficulty
                );
            },
            $selected
        );

        /*
         * Construimos la sesión.
         */
        $session = [
            'id' => (string) Str::uuid(),

            'level' => 1,

            'lessons' => $lessonNumbers,

            'questions' => $selected,

            'current' => 0,

            'answers' => [],

            /*
             * La configuración original se conserva para
             * conocer cómo fue iniciada la sesión.
             */
            'config' => [
                'lessons' => $lessonNumbers,
                'types' => $types,
                'difficulty' => $difficulty,
                'count' => $count,
            ],

            /*
             * Reservado para futuras métricas de práctica
             * y refuerzo.
             */
            'reinforcement' => [
                'enabled' => true,
                'queue' => [],
            ],

            'started_at' => now()->toDateTimeString(),
        ];

        session([
            self::SESSION_KEY => $session,
        ]);

        return $session;
    }

    /**
     * Evalúa la respuesta de la pregunta actual.
     *
     * Acepta:
     *
     * - string para respuestas normales;
     * - array para reorder y futuras interacciones
     *   que necesiten múltiples valores.
     */
    public function answer(
        array $session,
        string|array $answer
    ): array {
        $index = (int) (
            $session['current'] ?? 0
        );

        if (!isset(
            $session['questions'][$index]
        )) {
            throw ValidationException::withMessages([
                'practice' => 'La sesión ya ha terminado.',
            ]);
        }

        if (isset(
            $session['answers'][$index]
        )) {
            throw ValidationException::withMessages([
                'answer' => 'Esta pregunta ya fue respondida.',
            ]);
        }

        $question = $session['questions'][$index];

        /*
         * La evaluación queda centralizada en ExerciseEvaluator.
         */
        $evaluation = $this->evaluator->evaluate(
            $question,
            $answer
        );

        /*
         * Guardamos únicamente el resultado producido
         * por el evaluador.
         */
        $session['answers'][$index] = $evaluation;

        /*
         * Si la respuesta fue incorrecta, dejamos registrada
         * la posición para que el futuro sistema de refuerzo
         * pueda generar una nueva oportunidad.
         *
         * Todavía NO repetimos la pregunta aquí.
         */
        if (!($evaluation['correct'] ?? false)) {
            $session['reinforcement']['queue'][] = [
                'question_index' => $index,
                'lesson_number' => $question['lesson_number']
                    ?? null,
                'type' => $question['type']
                    ?? null,
            ];
        }

        session([
            self::SESSION_KEY => $session,
        ]);

        return $session;
    }

    /**
     * Avanza a la siguiente pregunta.
     */
    public function next(array $session): array
    {
        $index = (int) (
            $session['current'] ?? 0
        );

        /*
         * No se puede avanzar sin responder.
         */
        if (!isset(
            $session['answers'][$index]
        )) {
            throw ValidationException::withMessages([
                'answer' => 'Debes responder antes de continuar.',
            ]);
        }

        /*
         * No avanzamos más allá del último ejercicio.
         */
       $nextIndex = $index + 1;

if ($nextIndex > count($session['questions'])) {
    throw ValidationException::withMessages([
        'practice' => 'No se pudo determinar la siguiente pregunta.',
    ]);
}

$session['current'] = $nextIndex;

        session([
            self::SESSION_KEY => $session,
        ]);

        return $session;
    }

    /**
     * Genera el resumen final de la sesión.
     */
    public function summary(array $session): array
    {
        $byLesson = [];
        $byType = [];

        $correct = 0;

        $answers = $session['answers'] ?? [];
        $questions = $session['questions'] ?? [];

        foreach ($answers as $index => $answer) {

            if (!isset($questions[$index])) {
                continue;
            }

            $question = $questions[$index];

            $lesson = $question['lesson_number']
                ?? 0;

            $type = $question['type']
                ?? 'unknown';

            $lessonTitle = $question['lesson_title']
                ?? "Lección {$lesson}";

            $typeLabel = $question['type_label']
                ?? $type;

            /*
             * Inicializamos la estadística de la lección.
             */
            $byLesson[$lesson] ??= [
                'title' => $lessonTitle,
                'total' => 0,
                'correct' => 0,
            ];

            /*
             * Inicializamos la estadística de modalidad.
             */
            $byType[$type] ??= [
                'label' => $typeLabel,
                'total' => 0,
                'correct' => 0,
            ];

            $byLesson[$lesson]['total']++;
            $byType[$type]['total']++;

            if ($answer['correct'] ?? false) {

                $correct++;

                $byLesson[$lesson]['correct']++;

                $byType[$type]['correct']++;
            }
        }

        $total = count($answers);

        /*
         * Calculamos porcentajes individuales para que las
         * vistas no tengan que repetir esta lógica.
         */
        foreach ($byLesson as &$lesson) {

            $lesson['percentage'] =
                $lesson['total'] > 0
                    ? (int) round(
                        ($lesson['correct'] / $lesson['total']) * 100
                    )
                    : 0;
        }

        unset($lesson);

        foreach ($byType as &$type) {

            $type['percentage'] =
                $type['total'] > 0
                    ? (int) round(
                        ($type['correct'] / $type['total']) * 100
                    )
                    : 0;
        }

        unset($type);

        /*
         * Identificamos qué áreas necesitan refuerzo.
         *
         * El umbral es 70%, igual que el utilizado
         * actualmente por result.blade.php.
         */
        $reinforcement = [
            'lessons' => [],
            'types' => [],
        ];

        foreach ($byLesson as $lessonNumber => $lesson) {

            if (
                $lesson['total'] > 0
                && $lesson['percentage'] < 70
            ) {
                $reinforcement['lessons'][] = [
                    'number' => $lessonNumber,
                    'title' => $lesson['title'],
                    'percentage' => $lesson['percentage'],
                ];
            }
        }

        foreach ($byType as $typeCode => $type) {

            if (
                $type['total'] > 0
                && $type['percentage'] < 70
            ) {
                $reinforcement['types'][] = [
                    'type' => $typeCode,
                    'label' => $type['label'],
                    'percentage' => $type['percentage'],
                ];
            }
        }

        return [
            'total' => $total,

            'correct' => $correct,

            'incorrect' => $total - $correct,

            'percentage' => $total
                ? (int) round(
                    ($correct / $total) * 100
                )
                : 0,

            'by_lesson' => $byLesson,

            'by_type' => $byType,

            /*
             * Información preparada para el futuro sistema
             * de refuerzo inteligente.
             */
            'reinforcement' => $reinforcement,
        ];
    }
}